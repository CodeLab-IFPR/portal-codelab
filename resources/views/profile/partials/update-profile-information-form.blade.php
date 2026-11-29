<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<section class="admin-ui-card admin-ui-card-form mb-4" aria-labelledby="profile-information-title">
    <h2 class="admin-ui-card-title" id="profile-information-title">{{ __('Profile Information') }}</h2>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')
        <input type="hidden" name="cropped_image" id="cropped_image" value="{{ old('cropped_image') }}">

        <div class="admin-ui-grid">
            <div class="admin-ui-field align-items-center">
                @php($profileImage = old('cropped_image') ?: ($user->imagem ? asset('imagens/users/'.$user->imagem) : null))
                <img id="profileImagePreview" @if($profileImage) src="{{ $profileImage }}" @else hidden @endif
                    alt="{{ old('alt', $user->alt) ?: 'Foto de perfil' }}" width="160" height="160"
                    class="rounded-circle object-fit-cover">
                <input type="file" name="imagem" id="inputImagem" accept="image/*" hidden>
                <button type="button" class="admin-ui-btn admin-ui-btn-secondary" id="chooseProfileImage">
                    <i class="bi bi-pencil" aria-hidden="true"></i> Alterar foto
                </button>
                @error('imagem')
                    <p class="admin-ui-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="name" class="admin-ui-label">{{ __('Name') }}</label>
                <input type="text" id="name" name="name" class="admin-ui-input @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <p class="admin-ui-error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="cargo" class="admin-ui-label">Cargo</label>
                <input type="text" id="cargo" name="cargo" class="admin-ui-input @error('cargo') is-invalid @enderror"
                    value="{{ old('cargo', $user->cargo) }}" placeholder="Cargo..."
                    @error('cargo') aria-invalid="true" aria-describedby="cargo-error" @enderror>
                @error('cargo')
                    <p class="admin-ui-error" id="cargo-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="cpf" class="admin-ui-label">CPF</label>
                <input type="text" id="cpf" name="cpf" class="admin-ui-input @error('cpf') is-invalid @enderror"
                    value="{{ old('cpf', $user->cpf) }}" placeholder="CPF..."
                    @error('cpf') aria-invalid="true" aria-describedby="cpf-error" @enderror>
                @error('cpf')
                    <p class="admin-ui-error" id="cpf-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="email" class="admin-ui-label">{{ __('Email') }}</label>
                <input type="email" id="email" name="email" class="admin-ui-input @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}" required autocomplete="email"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="admin-ui-error" id="email-error">{{ $message }}</p>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <p class="admin-ui-helper">{{ __('Your email address is unverified.') }}</p>
                    <div>
                        <button type="submit" form="send-verification" class="admin-ui-btn admin-ui-btn-secondary">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </div>
                    @if (session('status') === 'verification-link-sent')
                        <p class="admin-ui-helper text-success" role="status">{{ __('A new verification link has been sent to your email address.') }}</p>
                    @endif
                @endif
            </div>

            <div class="admin-ui-field">
                <label for="inputWhatsapp" class="admin-ui-label">WhatsApp (com DDD)</label>
                <input type="text" id="inputWhatsapp" name="whatsapp" class="admin-ui-input @error('whatsapp') is-invalid @enderror"
                    value="{{ old('whatsapp', $user->whatsapp) }}" placeholder="WhatsApp..." inputmode="numeric" oninput="this.value = formatWhatsapp(this.value)"
                    @error('whatsapp') aria-invalid="true" aria-describedby="inputWhatsapp-error" @enderror>
                @error('whatsapp')
                    <p class="admin-ui-error" id="inputWhatsapp-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="biografia" class="admin-ui-label">Biografia</label>
                <textarea id="biografia" name="biografia" class="admin-ui-textarea @error('biografia') is-invalid @enderror" rows="5"
                    placeholder="Biografia..." @error('biografia') aria-invalid="true" aria-describedby="biografia-error" @enderror>{{ old('biografia', $user->biografia) }}</textarea>
                @error('biografia')
                    <p class="admin-ui-error" id="biografia-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="linkedin" class="admin-ui-label">LinkedIn</label>
                <input type="url" id="linkedin" name="linkedin" class="admin-ui-input @error('linkedin') is-invalid @enderror"
                    value="{{ old('linkedin', $user->linkedin) }}" placeholder="LinkedIn URL"
                    @error('linkedin') aria-invalid="true" aria-describedby="linkedin-error" @enderror>
                @error('linkedin')
                    <p class="admin-ui-error" id="linkedin-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="github" class="admin-ui-label">GitHub</label>
                <input type="url" id="github" name="github" class="admin-ui-input @error('github') is-invalid @enderror"
                    value="{{ old('github', $user->github) }}" placeholder="GitHub URL"
                    @error('github') aria-invalid="true" aria-describedby="github-error" @enderror>
                @error('github')
                    <p class="admin-ui-error" id="github-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="alt" class="admin-ui-label">Texto alternativo da foto</label>
                <input type="text" id="alt" name="alt" class="admin-ui-input @error('alt') is-invalid @enderror"
                    value="{{ old('alt', $user->alt) }}" placeholder="Texto alternativo..."
                    @error('alt') aria-invalid="true" aria-describedby="alt-error" @enderror>
                @error('alt')
                    <p class="admin-ui-error" id="alt-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="admin-ui-actions">
            @if (session('status') === 'profile-updated')
                <p class="admin-ui-helper text-success" role="status">{{ __('Saved.') }}</p>
            @endif
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">{{ __('Save') }}</button>
        </div>
    </form>
</section>

<section class="admin-ui-card admin-ui-card-form" aria-labelledby="profile-password-title">
    <h2 class="admin-ui-card-title" id="profile-password-title">{{ __('Update Password') }}</h2>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="admin-ui-grid">
            <div class="admin-ui-field">
                @php($passwordError = $errors->updatePassword->first('current_password') ?: $errors->first('current_password'))
                <label for="update_password_current_password" class="admin-ui-label">{{ __('Current Password') }}</label>
                <input type="password" id="update_password_current_password" name="current_password"
                    class="admin-ui-input @if($passwordError) is-invalid @endif" required autocomplete="current-password"
                    @if($passwordError) aria-invalid="true" aria-describedby="update_password_current_password-error" @endif>
                @if ($passwordError)
                    <p class="admin-ui-error" id="update_password_current_password-error">{{ $passwordError }}</p>
                @endif
            </div>

            <div class="admin-ui-field">
                @php($passwordError = $errors->updatePassword->first('password') ?: $errors->first('password'))
                <label for="update_password_password" class="admin-ui-label">{{ __('New Password') }}</label>
                <input type="password" id="update_password_password" name="password"
                    class="admin-ui-input @if($passwordError) is-invalid @endif" required autocomplete="new-password"
                    @if($passwordError) aria-invalid="true" aria-describedby="update_password_password-error" @endif>
                @if ($passwordError)
                    <p class="admin-ui-error" id="update_password_password-error">{{ $passwordError }}</p>
                @endif
            </div>

            <div class="admin-ui-field">
                @php($passwordError = $errors->updatePassword->first('password_confirmation') ?: $errors->first('password_confirmation'))
                <label for="update_password_password_confirmation" class="admin-ui-label">{{ __('Confirm Password') }}</label>
                <input type="password" id="update_password_password_confirmation" name="password_confirmation"
                    class="admin-ui-input @if($passwordError) is-invalid @endif" required autocomplete="new-password"
                    @if($passwordError) aria-invalid="true" aria-describedby="update_password_password_confirmation-error" @endif>
                @if ($passwordError)
                    <p class="admin-ui-error" id="update_password_password_confirmation-error">{{ $passwordError }}</p>
                @endif
            </div>
        </div>

        <div class="admin-ui-actions">
            @if (session('status') === 'password-updated')
                <p class="admin-ui-helper text-success" role="status">{{ __('Saved.') }}</p>
            @elseif (session('status') === 'password-error')
                <p class="admin-ui-error" role="alert">{{ __('Erro: Senha atual incorreta ou senhas não coincidem.') }}</p>
            @endif
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">{{ __('Save') }}</button>
        </div>
    </form>
</section>

<div class="modal fade" id="profileCropModal" tabindex="-1" aria-labelledby="profileCropTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content admin-ui-card">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold" id="profileCropTitle">Recortar imagem</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <img id="profileCropImage" alt="Imagem para recortar" class="d-block mw-100">
                    </div>
                    <div class="col-md-4">
                        <div id="profileCropPreview" class="mx-auto rounded-circle overflow-hidden border"
                            style="width: 140px; height: 140px;"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="admin-ui-btn admin-ui-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="admin-ui-btn admin-ui-btn-primary" id="cropProfileImage">Recortar</button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.js"></script>

<script>
    function formatWhatsapp(value) {
        const digits = value.replace(/\D/g, '').slice(0, 11);

        if (digits.length <= 2) {
            return digits;
        }

        if (digits.length <= 7) {
            return '(' + digits.slice(0, 2) + ') ' + digits.slice(2);
        }

        return '(' + digits.slice(0, 2) + ') ' + digits.slice(2, 7) + '-' + digits.slice(7);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const whatsapp = document.getElementById('inputWhatsapp');
        whatsapp.value = formatWhatsapp(whatsapp.value);

        const imageInput = document.getElementById('inputImagem');
        const chooseImage = document.getElementById('chooseProfileImage');
        const image = document.getElementById('profileCropImage');
        const preview = document.getElementById('profileImagePreview');
        const modalElement = document.getElementById('profileCropModal');
        const cropButton = document.getElementById('cropProfileImage');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        let cropper;
        let imageUrl;

        chooseImage.addEventListener('click', () => imageInput.click());
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (!file) return;

            imageUrl = URL.createObjectURL(file);
            image.src = imageUrl;
            cropButton.disabled = true;
            modal.show();
        });

        modalElement.addEventListener('shown.bs.modal', () => {
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 3,
                preview: '#profileCropPreview',
                ready: () => { cropButton.disabled = false; },
            });
        });

        modalElement.addEventListener('hidden.bs.modal', () => {
            cropper?.destroy();
            cropper = null;
            image.removeAttribute('src');
            URL.revokeObjectURL(imageUrl);
            imageInput.value = '';
            chooseImage.focus();
        });

        cropButton.addEventListener('click', () => {
            const size = 160;
            const cropped = cropper.getCroppedCanvas({ width: size, height: size });
            const canvas = document.createElement('canvas');
            canvas.width = canvas.height = size;

            const context = canvas.getContext('2d');
            context.beginPath();
            context.arc(size / 2, size / 2, size / 2, 0, 2 * Math.PI);
            context.clip();
            context.drawImage(cropped, 0, 0);

            const imageData = canvas.toDataURL('image/png');
            document.getElementById('cropped_image').value = imageData;
            preview.src = imageData;
            preview.hidden = false;
            modal.hide();
        });
    });
</script>
