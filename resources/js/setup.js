import Ajax from './libs/ajax';

document.addEventListener('DOMContentLoaded', () => {
    const STEPS = [1, 2, 3, 4];
    const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Gender-based inheritance: wardens belong to the chief warden of their gender,
    // and each hostel type belongs to one gender.
    const HOSTEL_TYPE_GENDER = { gents: 'male', ladies: 'female' };
    const GENDER_LABEL = { male: 'Male', female: 'Female' };

    const ADMIN_FIELDS = { name: 'name', email: 'email', phone: 'phone number', password: 'password', gender: 'gender' };
    const WARDEN_FIELDS = { name: 'name', email: 'email', phone: 'phone number', gender: 'gender' };
    const HOSTEL_FIELDS = { name: 'name', category: 'category', type: 'hostel type', assigned_warden: 'assigned warden' };
    const ROW_TITLES = {
        'super-admin-row': 'Chief Warden',
        'warden-row': 'Warden',
        'hostel-row': 'Hostel',
    };

    const state = {
        started: false,
        currentStep: 1,
        // Highest step the user has legitimately reached; step buttons beyond it stay disabled.
        maxReachedStep: 1,
        institutionSkipped: false,
        wardensSkipped: false,
        submitting: false,
    };

    const byId = (id) => document.getElementById(id);
    const qsAll = (selector, root = document) => Array.from(root.querySelectorAll(selector));

    const dom = {
        welcomeScreen: byId('welcome-screen'),
        setupSteps: byId('setup-steps'),
        setupComplete: byId('setup-complete'),
        setupErrors: byId('setup-errors'),
        progressBar: byId('progress-bar'),
        setupContainer: byId('setup-container'),
        superAdminList: byId('super-admin-list'),
        wardenList: byId('warden-list'),
        hostelList: byId('hostel-list'),
        hostelActions: byId('hostel-actions'),
        hostelNoWardens: byId('hostel-no-wardens'),
        finishBtn: byId('finish-setup-btn'),
        skipHostelsBtn: byId('skip-hostels-btn'),
        superAdminTemplate: byId('super-admin-template'),
        wardenTemplate: byId('warden-template'),
        hostelTemplate: byId('hostel-template'),
        institutionName: byId('institution-name'),
        institutionAddress: byId('institution-address'),
        institutionType: byId('institution-type'),
    };

    /* ------------------------------------------------------------------ */
    /* Visibility & navigation                                             */
    /* ------------------------------------------------------------------ */

    function showBlock(element) {
        if (element) element.classList.remove('hidden');
    }

    function hideBlock(element) {
        if (element) element.classList.add('hidden');
    }

    function startSetup() {
        if (state.started) return;
        state.started = true;
        hideBlock(dom.welcomeScreen);
        showBlock(dom.setupSteps);
        addSuperAdminRow();
        addWardenRow();
        addHostelRow();
        bindStepNavigation();
        goToStep(1);
    }

    function goToStep(step) {
        STEPS.forEach((s) => {
            const el = byId(`step${s}`);
            if (el) el.classList.toggle('hidden', s !== step);
        });

        state.currentStep = step;
        state.maxReachedStep = Math.max(state.maxReachedStep, step);

        if (step === 4) {
            prepareHostelStep();
        }

        updateProgress();
        hideErrors();

        // The page scrolls now; bring the top of the card back into view on long forms.
        if (dom.setupContainer && dom.setupContainer.getBoundingClientRect().top < 0) {
            dom.setupContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function updateProgress() {
        const step = state.currentStep;

        STEPS.forEach((s) => {
            const icon = byId(`step${s}-icon`);
            if (!icon) return;

            const isDone = s <= step;
            const isReachable = s <= state.maxReachedStep;

            icon.disabled = !isReachable || state.submitting;
            icon.classList.toggle('bg-blue-600', isDone);
            icon.classList.toggle('text-white', isDone);
            icon.classList.toggle('bg-blue-100', !isDone && isReachable);
            icon.classList.toggle('text-blue-700', !isDone && isReachable);
            icon.classList.toggle('bg-gray-300', !isReachable);
            icon.classList.toggle('text-gray-600', !isReachable);

            if (s === step) {
                icon.setAttribute('aria-current', 'step');
            } else {
                icon.removeAttribute('aria-current');
            }
        });

        if (dom.progressBar) {
            dom.progressBar.style.width = `${((step - 1) / (STEPS.length - 1)) * 100}%`;
        }
    }

    function bindStepNavigation() {
        const advanceHandlers = {
            1: submitSuperAdmins,
            2: submitInstitution,
            3: submitWardens,
        };

        qsAll('.step-nav').forEach((button) => {
            button.addEventListener('click', () => {
                const target = Number(button.dataset.step || 1);
                if (state.submitting || target === state.currentStep) return;
                if (target < 1 || target > state.maxReachedStep) return;

                if (target < state.currentStep) {
                    goToStep(target);
                    return;
                }

                // Moving forward behaves exactly like pressing "Next" on the current step,
                // so whatever was typed here is validated rather than silently dropped.
                const advance = advanceHandlers[state.currentStep];
                if (advance) advance(target);
            });
        });
    }

    /* ------------------------------------------------------------------ */
    /* Errors                                                              */
    /* ------------------------------------------------------------------ */

    function showErrors(errors) {
        if (!dom.setupErrors) return;
        dom.setupErrors.replaceChildren(
            ...errors.map((err) => {
                const line = document.createElement('div');
                line.textContent = String(err);
                return line;
            })
        );
        dom.setupErrors.classList.remove('hidden');

        const rect = dom.setupErrors.getBoundingClientRect();
        if (rect.top < 0 || rect.bottom > window.innerHeight) {
            dom.setupErrors.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function hideErrors() {
        if (!dom.setupErrors) return;
        dom.setupErrors.classList.add('hidden');
        dom.setupErrors.replaceChildren();
    }

    // Server messages look like "Chief warden 1 ...", "Setup failed: Warden email already exists: ...".
    // Map them back to the step the user has to fix.
    function stepForErrors(errors) {
        const patterns = [
            [/^chief warden/i, 1],
            [/^institution/i, 2],
            [/^warden/i, 3],
            [/^hostel/i, 4],
        ];

        let earliest = null;
        errors.forEach((err) => {
            const message = String(err).replace(/^setup failed:\s*/i, '');
            const match = patterns.find(([pattern]) => pattern.test(message));
            if (match && (earliest === null || match[1] < earliest)) {
                earliest = match[1];
            }
        });
        return earliest;
    }

    /* ------------------------------------------------------------------ */
    /* Repeatable rows                                                     */
    /* ------------------------------------------------------------------ */

    function addRow(list, template, rowClass) {
        if (!list || !template) return;
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector(`.${rowClass}`);
        if (row) {
            attachRemoveHandler(row, list, rowClass);
        }
        list.appendChild(clone);
        updateRowTitles(list, rowClass);
    }

    function addSuperAdminRow() {
        addRow(dom.superAdminList, dom.superAdminTemplate, 'super-admin-row');
    }

    function addWardenRow() {
        addRow(dom.wardenList, dom.wardenTemplate, 'warden-row');
    }

    function addHostelRow() {
        addRow(dom.hostelList, dom.hostelTemplate, 'hostel-row');
        refreshWardenSelects(collectWardens().data);
    }

    function attachRemoveHandler(row, list, rowClass) {
        const removeBtn = row.querySelector('.remove-row');
        if (!removeBtn) return;
        removeBtn.addEventListener('click', () => {
            row.remove();
            updateRowTitles(list, rowClass);
        });
    }

    function updateRowTitles(list, rowClass) {
        const rows = qsAll(`.${rowClass}`, list);
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-row');
            if (removeBtn) {
                removeBtn.style.display = rows.length > 1 ? 'inline-flex' : 'none';
            }
            const title = row.querySelector('h3');
            if (title && ROW_TITLES[rowClass]) {
                title.textContent = `${ROW_TITLES[rowClass]} ${index + 1}`;
            }
        });
    }

    /* ------------------------------------------------------------------ */
    /* Collecting & validating                                             */
    /* ------------------------------------------------------------------ */

    function readRow(row, keys) {
        const data = {};
        keys.forEach((key) => {
            const field = row.querySelector(`[data-field="${key}"]`);
            const value = field ? String(field.value ?? '') : '';
            data[key] = key === 'password' ? value : value.trim();
        });
        return data;
    }

    // Rows keep the number shown in their heading so error messages match what the user sees.
    // Completely blank rows are ignored: an untouched optional row means "nothing to add".
    function collectRows(list, rowClass, keys) {
        return qsAll(`.${rowClass}`, list)
            .map((row, index) => ({ number: index + 1, data: readRow(row, keys) }))
            .filter(({ data }) => keys.some((key) => data[key] !== ''));
    }

    function joinWords(words) {
        if (words.length <= 1) return words.join('');
        return `${words.slice(0, -1).join(', ')} and ${words[words.length - 1]}`;
    }

    function missingFieldsError(label, data, fieldLabels) {
        const missing = Object.keys(fieldLabels).filter((key) => !data[key]).map((key) => fieldLabels[key]);
        if (!missing.length) return null;
        return `${label}: ${joinWords(missing)} ${missing.length > 1 ? 'are' : 'is'} required.`;
    }

    function duplicateEmailErrors(rows, title) {
        const errors = [];
        const seen = new Map();
        rows.forEach(({ number, data }) => {
            const email = (data.email || '').toLowerCase();
            if (!email) return;
            if (seen.has(email)) {
                errors.push(`${title} ${number}: email ${data.email} is already used by ${title} ${seen.get(email)}.`);
            } else {
                seen.set(email, number);
            }
        });
        return errors;
    }

    function collectAdmins() {
        const rows = collectRows(dom.superAdminList, 'super-admin-row', Object.keys(ADMIN_FIELDS));
        const errors = [];

        if (!rows.length) {
            errors.push('Add at least one chief warden.');
        }

        rows.forEach(({ number, data }) => {
            const label = `Chief Warden ${number}`;
            const missing = missingFieldsError(label, data, ADMIN_FIELDS);
            if (missing) errors.push(missing);
            if (data.email && !EMAIL_PATTERN.test(data.email)) {
                errors.push(`${label}: email address is not valid.`);
            }
            if (data.password && data.password.length < 8) {
                errors.push(`${label}: password must be at least 8 characters.`);
            }
        });

        errors.push(...duplicateEmailErrors(rows, 'Chief Warden'));

        return { data: rows.map(({ data }) => data), errors };
    }

    function collectInstitution() {
        const data = {
            name: dom.institutionName ? dom.institutionName.value.trim() : '',
            address: dom.institutionAddress ? dom.institutionAddress.value.trim() : '',
            type: dom.institutionType ? dom.institutionType.value : '',
        };

        // Skipped, or left blank: the institution is simply not created.
        if (state.institutionSkipped || (!data.name && !data.address)) {
            return { data: null, errors: [] };
        }

        const errors = [];
        if (!data.name || !data.address) {
            errors.push('Institution name and address are both required (or skip this step).');
        }
        if (!data.type) {
            errors.push('Institution type is required.');
        }
        return { data, errors };
    }

    function collectWardens(admins = null) {
        if (state.wardensSkipped) {
            return { data: [], errors: [] };
        }

        const rows = collectRows(dom.wardenList, 'warden-row', Object.keys(WARDEN_FIELDS));
        const errors = [];
        const chiefs = admins ?? collectAdmins().data;
        const chiefEmails = new Set(chiefs.map((a) => a.email.toLowerCase()));
        const chiefGenders = new Set(chiefs.map((a) => a.gender).filter(Boolean));

        rows.forEach(({ number, data }) => {
            const label = `Warden ${number}`;
            const missing = missingFieldsError(label, data, WARDEN_FIELDS);
            if (missing) errors.push(missing);
            if (data.email && !EMAIL_PATTERN.test(data.email)) {
                errors.push(`${label}: email address is not valid.`);
            }
            if (data.gender && !chiefGenders.has(data.gender)) {
                errors.push(`${label}: is ${data.gender}, but there is no ${data.gender} chief warden. Add one in step 1 or change the gender.`);
            }
            if (data.email && chiefEmails.has(data.email.toLowerCase())) {
                errors.push(`${label}: email ${data.email} is already used by a chief warden.`);
            }
        });

        errors.push(...duplicateEmailErrors(rows, 'Warden'));

        return { data: rows.map(({ data }) => data), errors };
    }

    function collectHostels(wardens) {
        // Without wardens no hostel can be assigned, so step 4 is finished without hostels.
        if (!wardens.length) {
            return { data: [], errors: [] };
        }

        const rows = collectRows(dom.hostelList, 'hostel-row', Object.keys(HOSTEL_FIELDS));
        const errors = [];
        const wardenGenders = new Map(wardens.map((w) => [w.email.toLowerCase(), w.gender]));
        const seenNames = new Map();

        rows.forEach(({ number, data }) => {
            const label = `Hostel ${number}`;
            const missing = missingFieldsError(label, data, HOSTEL_FIELDS);
            if (missing) errors.push(missing);
            const wardenGender = data.assigned_warden ? wardenGenders.get(data.assigned_warden.toLowerCase()) : undefined;
            if (data.assigned_warden && wardenGender === undefined) {
                errors.push(`${label}: the assigned warden no longer exists. Please choose another.`);
            } else if (data.type && wardenGender && HOSTEL_TYPE_GENDER[data.type] !== wardenGender) {
                errors.push(`${label}: a ${data.type} hostel needs a ${HOSTEL_TYPE_GENDER[data.type]} warden.`);
            }

            const nameKey = data.name.toLowerCase();
            if (nameKey) {
                if (seenNames.has(nameKey)) {
                    errors.push(`${label}: name "${data.name}" is already used by Hostel ${seenNames.get(nameKey)}.`);
                } else {
                    seenNames.set(nameKey, number);
                }
            }
        });

        return { data: rows.map(({ data }) => data), errors };
    }

    // Re-validates every step from what is currently in the form, so edits made after
    // going back (or after jumping between steps) are never lost or sent unvalidated.
    function validateAll({ skipHostels = false } = {}) {
        const admins = collectAdmins();
        if (admins.errors.length) return { step: 1, errors: admins.errors };

        const institution = collectInstitution();
        if (institution.errors.length) return { step: 2, errors: institution.errors };

        const wardens = collectWardens(admins.data);
        if (wardens.errors.length) return { step: 3, errors: wardens.errors };

        const hostels = skipHostels ? { data: [], errors: [] } : collectHostels(wardens.data);
        if (hostels.errors.length) return { step: 4, errors: hostels.errors };

        return {
            payload: {
                super_admins: admins.data,
                institution: institution.data,
                wardens: wardens.data,
                hostels: hostels.data,
            },
        };
    }

    /* ------------------------------------------------------------------ */
    /* Step actions                                                        */
    /* ------------------------------------------------------------------ */

    function proceed(errors, target) {
        if (errors.length) {
            showErrors(errors);
            return;
        }
        goToStep(target);
    }

    function submitSuperAdmins(target = 2) {
        proceed(collectAdmins().errors, target);
    }

    function submitInstitution(target = 3) {
        state.institutionSkipped = false;
        proceed(collectInstitution().errors, target);
    }

    function skipInstitution() {
        state.institutionSkipped = true;
        goToStep(3);
    }

    function submitWardens(target = 4) {
        state.wardensSkipped = false;
        proceed(collectWardens().errors, target);
    }

    function skipWardens() {
        state.wardensSkipped = true;
        goToStep(4);
    }

    function goToWardens() {
        state.wardensSkipped = false;
        goToStep(3);
    }

    function prepareHostelStep() {
        const wardens = collectWardens().data;
        refreshWardenSelects(wardens);

        const noWardens = wardens.length === 0;
        dom.hostelNoWardens?.classList.toggle('hidden', !noWardens);
        dom.hostelList?.classList.toggle('hidden', noWardens);
        dom.hostelActions?.classList.toggle('hidden', noWardens);
    }

    function finishSetup() {
        submitWith({ skipHostels: false });
    }

    function skipHostels() {
        submitWith({ skipHostels: true });
    }

    function submitWith(options) {
        if (state.submitting) return;

        const result = validateAll(options);
        if (result.errors) {
            if (result.step !== state.currentStep) {
                goToStep(result.step);
            }
            showErrors(result.errors);
            return;
        }

        submitSetup(result.payload);
    }

    function setSubmitting(isSubmitting) {
        state.submitting = isSubmitting;

        if (dom.finishBtn) {
            dom.finishBtn.disabled = isSubmitting;
            dom.finishBtn.setAttribute('aria-busy', String(isSubmitting));
            dom.finishBtn.querySelector('[data-spinner]')?.classList.toggle('hidden', !isSubmitting);
            const label = dom.finishBtn.querySelector('[data-label]');
            if (label) label.textContent = isSubmitting ? 'Finishing…' : 'Finish Setup';
        }
        if (dom.skipHostelsBtn) {
            dom.skipHostelsBtn.disabled = isSubmitting;
        }
        updateProgress();
    }

    async function submitSetup(payload) {
        hideErrors();
        setSubmitting(true);

        try {
            const response = await Ajax.post('/setup/update', payload);
            const result = response.data && typeof response.data === 'object' ? response.data : {};

            if (!response.ok || !result.status) {
                const errors = Array.isArray(result.errors) && result.errors.length
                    ? result.errors
                    : [result.message || `Setup failed (HTTP ${response.status}). Please try again.`];

                const step = stepForErrors(errors);
                if (step && step !== state.currentStep) {
                    goToStep(step);
                }
                showErrors(errors);
                return;
            }

            hideBlock(dom.setupSteps);
            showBlock(dom.setupComplete);
            setCompleteLayout();
        } catch (error) {
            showErrors(['An unexpected error occurred. Please check your connection and try again.']);
        } finally {
            setSubmitting(false);
        }
    }

    function setCompleteLayout() {
        if (!dom.setupContainer) return;
        dom.setupContainer.classList.remove('p-6', 'sm:p-10', 'md:p-16');
        dom.setupContainer.classList.add('p-0', 'overflow-hidden');
    }

    function refreshWardenSelects(wardens) {
        const available = wardens.filter((w) => w.email);

        qsAll('.warden-select').forEach((select) => {
            const current = select.value;

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.disabled = true;
            placeholder.textContent = available.length ? 'Assign warden' : 'No wardens added';

            const options = available.map((warden) => {
                const option = document.createElement('option');
                option.value = warden.email;
                const who = warden.name ? `${warden.name} (${warden.email})` : warden.email;
                option.textContent = GENDER_LABEL[warden.gender] ? `${who}, ${GENDER_LABEL[warden.gender]}` : who;
                return option;
            });

            select.replaceChildren(placeholder, ...options);

            if (current && available.some((w) => w.email === current)) {
                select.value = current;
            } else {
                placeholder.selected = true;
            }
        });
    }

    window.startSetup = startSetup;
    window.addSuperAdminRow = addSuperAdminRow;
    window.addWardenRow = addWardenRow;
    window.addHostelRow = addHostelRow;
    window.skipInstitution = skipInstitution;
    window.skipWardens = skipWardens;
    window.skipHostels = skipHostels;
    window.goToWardens = goToWardens;
    window.submitSuperAdmins = () => submitSuperAdmins();
    window.submitInstitution = () => submitInstitution();
    window.submitWardens = () => submitWardens();
    window.finishSetup = finishSetup;

    const complete = dom.setupComplete;
    if (complete && !complete.classList.contains('hidden')) {
        setCompleteLayout();
        showBlock(complete);
    }
});
