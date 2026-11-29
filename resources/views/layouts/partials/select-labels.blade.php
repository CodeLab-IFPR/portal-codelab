<script>
    document.addEventListener('click', (event) => {
        const label = event.target.closest?.('label');
        const select = label?.control;

        // Keep the accessible label while blocking its synthetic click on the native select.
        if (select instanceof HTMLSelectElement && !select.contains(event.target)) {
            event.preventDefault();
        }
    });
</script>
