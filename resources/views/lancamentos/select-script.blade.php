<script>
    document.addEventListener('DOMContentLoaded', () => {
        const $ = window.jQuery;
        if (!$?.fn.select2) return;

        $('[data-lancamento-select]').each(function () {
            const select = $(this);
            const modal = select.closest('.admin-ui-filter-modal');
            select.select2({
                width: '100%',
                dropdownParent: modal.length ? modal : select.closest('.admin-ui-field'),
                minimumResultsForSearch: this.name === 'certificado_status' ? Infinity : 8,
            });
        });
    });
</script>
