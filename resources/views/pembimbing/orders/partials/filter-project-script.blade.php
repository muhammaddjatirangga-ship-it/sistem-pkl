<script>
    (function() {
        const companyInput = document.querySelector('input[type="hidden"][name="testing_company_id"]')
            ?? document.getElementById('testing_company_id-value');
        const projectSelect = document.getElementById('project_id');

        if (!companyInput || !projectSelect) {
            return;
        }

        function saringProject() {
            const companyId = companyInput.value.trim();
            let pilihanTersembunyi = false;

            Array.from(projectSelect.options).forEach(function(option) {
                if (option.value === '') {
                    return;
                }

                const cocok = companyId === '' || option.dataset.companyId === companyId;

                option.hidden = !cocok;
                option.disabled = !cocok;

                if (!cocok && option.selected) {
                    option.selected = false;
                    pilihanTersembunyi = true;
                }
            });

            if (pilihanTersembunyi) {
                projectSelect.value = '';
            }
        }

        companyInput.addEventListener('change', saringProject);
        projectSelect.addEventListener('focus', saringProject);
        saringProject();
    })();
</script>
