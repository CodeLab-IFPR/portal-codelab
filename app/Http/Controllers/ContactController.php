<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use ReCaptcha\ReCaptcha;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->string('search')->toString());
        $query = Contact::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('subject', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $mensagens = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('mensagens.index', compact('mensagens'));
    }

    public function show($id)
    {
        $mensagem = Contact::findOrFail($id);
        $mensagem->update(['read' => true]);
        return view('mensagens.show', compact('mensagem'));
    }
    
    public function markRead($id)
    {
        $mensagem = Contact::findOrFail($id);
        $mensagem->update(['read' => true]);
        return response()->json(['success' => 'Mensagem marcada como lida.']);
    }
    
    public function destroy($id)
    {
        $mensagem = Contact::findOrFail($id);
        $this->deleteAttachments($mensagem);
        $mensagem->delete();
        return response()->json(['success' => 'Mensagem excluída com sucesso.']);
    }

    public function deleteSelected(Request $request)
    {
        if (!$request->has('ids') || empty($request->ids)) {
            return response()->json(['error' => 'Nenhuma mensagem selecionada.'], 400);
        }

        $mensagens = Contact::whereIn('id', $request->ids)->get();
        foreach ($mensagens as $mensagem) {
            $this->deleteAttachments($mensagem);
            $mensagem->delete();
        }

        return response()->json(['success' => 'Mensagens excluídas com sucesso.']);
    }

    private function deleteAttachments($mensagem)
    {
        if ($mensagem->attachments) {
            $attachments = json_decode($mensagem->attachments, true);
            foreach ($attachments as $attachment) {
                $filePath = public_path($attachment);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }
    }

    public function sendMessage(Request $request)
    {
        $rateKey = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return back()->withErrors([
                'form' => 'Muitas tentativas. Tente novamente em alguns minutos.',
            ])->withInput();
        }

        RateLimiter::hit($rateKey, 60);

        if ($request->filled('website')) {
            return back()->withErrors([
                'form' => 'Falha na validação. Tente novamente.',
            ])->withInput();
        }

        $request->validate([
            'g-recaptcha-response' => ['required'],
        ]);

        $recaptcha = new ReCaptcha(env('NOCAPTCHA_SECRET'));
        $resp = $recaptcha
            ->setExpectedAction('contact')
            ->setScoreThreshold(0.5)
            ->verify($request->input('g-recaptcha-response'), $request->ip());

        if (!$resp->isSuccess()) {
            return back()->withErrors([
                'g-recaptcha-response' => 'Falha na validação. Tente novamente.',
            ])->withInput();
        }

        $data = $request->all();

        // Salvar a mensagem de contato no banco de dados
        $contact = Contact::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
        ]);

        // Enviar e-mail
        Mail::to($data['email'])->send(new ContactMessage($data));

        return redirect()->back()->with('success', 'Mensagem enviada com sucesso!');
    }

    public function markUnread($id)
    {
        $mensagem = Contact::findOrFail($id);
        $mensagem->update(['read' => false]);
        return response()->json(['success' => 'Mensagem marcada como não lida.']);
    }

    public function toggleRead($id)
    {
        $mensagem = Contact::findOrFail($id);
        $mensagem->update(['read' => !$mensagem->read]);
        return response()->json(['success' => 'Status da mensagem alterado.']);
    }

    public function markReadSelected(Request $request)
    {
        Contact::whereIn('id', $request->ids)->update(['read' => true]);
        return response()->json(['success' => 'Mensagens marcadas como lidas.']);
    }

    public function markUnreadSelected(Request $request)
    {
        Contact::whereIn('id', $request->ids)->update(['read' => false]);
        return response()->json(['success' => 'Mensagens marcadas como não lidas.']);
    }
}