@once
<link id="admin-date-picker-css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanilla-calendar-pro@3.4.2/styles/index.css">
<script src="https://cdn.jsdelivr.net/npm/vanilla-calendar-pro@3.4.2/index.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const fields = Array.from(document.querySelectorAll('input[type="date"][data-admin-date]'));
        const Calendar = window.VanillaCalendarPro?.Calendar;
        const ranges = fields.filter((input) => input.dataset.adminDateStart).map((end) => ({
            start: document.getElementById(end.dataset.adminDateStart),
            end,
        }));

        if (!Calendar || !document.getElementById('admin-date-picker-css').sheet) {
            ranges.forEach(({ start, end }) => {
                const updateMinimum = () => { end.min = start.value; };
                updateMinimum();
                start.addEventListener('input', updateMinimum);
            });
            return;
        }

        const defaultMinimum = '1000-01-01';
        const format = (iso) => iso.split('-').reverse().join('/');
        const dateValidator = document.createElement('input');
        dateValidator.type = 'date';

        const parse = (value) => {
            const match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(value.trim());
            dateValidator.value = match ? `${match[3]}-${match[2]}-${match[1]}` : '';
            return dateValidator.value;
        };

        const createPicker = (original, minimum) => {
            const label = original.labels[0];
            const modal = original.closest('.modal');
            const input = original.cloneNode();
            input.type = 'text';
            input.id = `${original.id}-display`;
            input.removeAttribute('name');
            input.removeAttribute('min');
            input.placeholder = 'dd/mm/aaaa';
            input.maxLength = 10;
            input.autocomplete = 'off';
            input.value = format(original.value);

            const control = document.createElement('div');
            control.className = 'admin-ui-date-picker';
            control.append(input);
            const icon = document.createElement('i');
            icon.className = 'bi bi-calendar3';
            icon.setAttribute('aria-hidden', 'true');
            control.append(icon);
            original.after(control);

            const calendar = new Calendar(input, {
                inputMode: true,
                locale: 'pt-BR',
                firstWeekday: 0,
                selectedWeekends: [],
                selectedTheme: 'light',
                positionToInput: 'auto',
                enableJumpToSelectedDate: true,
                enableDateToggle: false,
                dateMin: defaultMinimum,
                dateMax: '9999-12-31',
                displayDateMin: minimum,
                selectedDates: original.value ? [original.value] : [],
                styles: { calendar: 'vc admin-ui-calendar' },
                labels: {
                    application: label.textContent.trim(),
                    navigation: 'Navegação do calendário',
                    arrowNext: { month: 'Próximo mês', year: 'Próxima lista de anos' },
                    arrowPrev: { month: 'Mês anterior', year: 'Lista anterior de anos' },
                    month: 'Selecionar mês. Mês atual:',
                    months: 'Lista de meses',
                    year: 'Selecionar ano. Ano atual:',
                    years: 'Lista de anos',
                    week: 'Dias da semana',
                    dates: 'Dias do mês',
                },
                onInit(self) {
                    // Keep the popup inside the modal's focus trap and outside its scrollable body.
                    modal?.append(self.context.mainElement);
                },
                onChangeToInput(self) {
                    const selected = self.context.selectedDates[0];
                    if (!selected) return;
                    input.value = format(selected);
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    self.hide();
                },
            });
            calendar.init();

            const initialValue = original.value;
            original.type = 'hidden';
            original.value = initialValue;
            label.htmlFor = input.id;

            const syncValue = () => {
                const iso = parse(input.value);
                original.value = iso;
                if (input.value && (!iso || iso < defaultMinimum)) {
                    input.setCustomValidity('Informe uma data válida no formato dd/mm/aaaa.');
                } else if (iso && iso < minimum) {
                    input.setCustomValidity('A data final deve ser igual ou posterior à data de início.');
                } else {
                    input.setCustomValidity('');
                }
            };

            input.addEventListener('input', syncValue);
            input.addEventListener('change', () => {
                const iso = original.value;
                if (iso && input.validity.valid) {
                    calendar.set({ selectedDates: [iso] });
                } else if (!input.value) {
                    calendar.set({ selectedDates: null });
                }
            });
            modal?.addEventListener('hide.bs.modal', () => calendar.hide());
            modal?.querySelector('.modal-body')?.addEventListener('scroll', () => calendar.hide());
            syncValue();

            return {
                input,
                setMinimum(date) {
                    if (date === minimum) return;
                    minimum = date;
                    syncValue();
                    const selection = original.value && input.validity.valid ? [original.value] : null;
                    const focusDate = selection?.[0] || (date === defaultMinimum ? null : date);
                    calendar.set({
                        displayDateMin: date,
                        selectedDates: selection,
                        selectedMonth: focusDate ? Number(focusDate.slice(5, 7)) - 1 : null,
                        selectedYear: focusDate ? Number(focusDate.slice(0, 4)) : null,
                    });
                },
            };
        };

        const pickers = new Map(fields.map((input) => {
            const range = ranges.find(({ end }) => end === input);
            return [input, createPicker(input, range?.start.value || defaultMinimum)];
        }));

        ranges.forEach(({ start, end }) => {
            const startPicker = pickers.get(start);
            startPicker.input.addEventListener('input', () => {
                const minimum = startPicker.input.validity.valid ? start.value : '';
                pickers.get(end).setMinimum(minimum || defaultMinimum);
            });
        });
    });
</script>
@endonce
