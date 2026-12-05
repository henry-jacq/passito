<!-- Main Container -->
<div class="flex items-center justify-center min-h-screen px-4 py-8 bg-gray-100 md:py-12">
    <!-- Setup Box -->
    <div id="setup-container" class="w-full max-w-4xl p-6 bg-white shadow-xl rounded-2xl sm:p-10 md:p-16">
        <!-- Welcome Screen -->
        <div id="welcome-screen" class="max-w-3xl mx-auto text-center space-y-10 md:space-y-14">
            <!-- Logo and Title -->
            <div class="flex items-center justify-center space-x-3">
                <svg class="text-gray-800 w-9 h-9" viewBox="0 0 92.105 92.1" aria-hidden="true">
                    <g transform="translate(-2.76 -2.77) scale(0.3254)" fill="currentColor">
                        <!-- Icon Content -->
                        <g xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M202.9,120.4L156,82.2c-3.5-2.9-8.6-2.9-12.1,0L97,120.5c-1.9,1.5-1.9,4.5,0,6l14.7,12c2.1,1.7,5.1,1.7,7.3,0l30.9-25.2l30.9,25.3c2.1,1.7,5.1,1.7,7.3,0l14.7-12C204.8,124.9,204.8,122,202.9,120.4z">
                            </path>
                            <path
                                d="M249.9,158.9l40.2-32.7c1.9-1.5,1.9-4.5,0-6L156,10.7c-3.5-2.9-8.6-2.9-12.1,0L9.9,120c-1.9,1.5-1.9,4.5,0,6l40.2,32.8L9.9,191.6c-1.9,1.5-1.9,4.5,0,6L124,290.7c2.5,2,6.2,0.3,6.2-3V193c0-2.9-1.3-5.7-3.6-7.5L94,158.9L72,141l-19-15.7c-1.4-1.1-1.4-3.3,0-4.5l93.4-76.2c2.1-1.7,5.1-1.7,7.3,0l93.4,76.2c1.4,1.1,1.4,3.3,0,4.5L228,140.9l-22.1,18l-32.6,26.6c-2.3,1.8-3.6,4.6-3.6,7.5v94.7c0,3.2,3.8,5,6.2,3L290,197.6c1.9-1.5,1.9-4.5,0-6L249.9,158.9zM73.9,178.3l26.7,21.8c1.3,1.1,2.2,2.8,2.2,4.5v28.8c0,1.6-1.9,2.6-3.1,1.5L53,196.8c-1.4-1.1-1.4-3.3,0-4.5l17.3-14.1C71.3,177.3,72.8,177.3,73.9,178.3zM197.3,233.4v-28.8c0-1.7,0.8-3.4,2.2-4.5l26.7-21.8c1-0.9,2.5-0.9,3.6,0l17.3,14.1c1.4,1.1,1.4,3.3,0,4.5L200.4,235C199.1,235.9,197.3,235.1,197.3,233.4z">
                            </path>
                        </g>
                    </g>
                </svg>
                <span class="text-3xl font-medium text-gray-800 font-heading">Passito</span>
            </div>
            <div class="space-y-6">
                <h1 class="text-2xl font-medium text-gray-800 md:text-3xl">Welcome to the Setup Wizard</h1>
                <p class="text-sm text-gray-500 md:text-base text-start">
                    We're excited to have you on board! This setup wizard will guide you through a few simple steps to
                    configure your application and get everything up and running in no time.
                </p>
                <div class="p-4 border-l-4 border-blue-400 rounded-md bg-blue-50 text-start">
                    <p class="text-sm text-blue-700 md:text-base">
                        Make sure you have the necessary details like institution information and user roles ready. If
                        you need assistance, check out our
                        <a href="https://github.com/henry-jacq/passito/tree/main/docs" target="_blank" rel="noopener noreferrer" class="text-blue-600 underline">documentation</a>
                        or
                        <a href="https://github.com/henry-jacq/passito/issues" target="_blank" rel="noopener noreferrer" class="text-blue-600 underline">open an issue</a>.
                    </p>
                </div>
            </div>

            <!-- Start Button -->
            <div>
                <button type="button" onclick="startSetup()"
                    class="px-8 py-3 text-lg font-medium text-white transition duration-300 ease-in-out bg-blue-600 shadow-lg rounded-3xl hover:bg-blue-700 hover:shadow-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                    Get Started
                    <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- Setup Steps -->
        <div id="setup-steps" class="hidden w-full">
            <div class="w-full max-w-3xl mx-auto space-y-8 md:space-y-10">
                <!-- Progress Bar: the track runs between the centres of the first and last step buttons -->
                <div class="relative">
                    <div class="absolute h-2 -translate-y-1/2 bg-gray-300 rounded-full left-4 right-4 top-1/2" aria-hidden="true">
                        <div id="progress-bar" class="h-2 transition-all duration-300 bg-blue-600 rounded-full" style="width: 0%;"></div>
                    </div>
                    <ol class="relative flex items-center justify-between" aria-label="Setup progress">
                        <li><button type="button" data-step="1" id="step1-icon" aria-label="Step 1: Chief wardens" title="Chief wardens" class="flex items-center justify-center w-8 h-8 text-sm font-bold text-gray-600 transition bg-gray-300 rounded-full step-nav focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed">1</button></li>
                        <li><button type="button" data-step="2" id="step2-icon" aria-label="Step 2: Institution" title="Institution" disabled class="flex items-center justify-center w-8 h-8 text-sm font-bold text-gray-600 transition bg-gray-300 rounded-full step-nav focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed">2</button></li>
                        <li><button type="button" data-step="3" id="step3-icon" aria-label="Step 3: Wardens" title="Wardens" disabled class="flex items-center justify-center w-8 h-8 text-sm font-bold text-gray-600 transition bg-gray-300 rounded-full step-nav focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed">3</button></li>
                        <li><button type="button" data-step="4" id="step4-icon" aria-label="Step 4: Hostels" title="Hostels" disabled class="flex items-center justify-center w-8 h-8 text-sm font-bold text-gray-600 transition bg-gray-300 rounded-full step-nav focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed">4</button></li>
                    </ol>
                </div>

                <div id="setup-errors" role="alert" aria-live="assertive" class="hidden p-4 space-y-1 text-sm text-red-700 border border-red-200 rounded-lg bg-red-50"></div>

                <!-- Step Content -->
                <div id="step-content">
                    <!-- Step 1: Create Chief Wardens -->
                    <div id="step1" class="hidden w-full p-2 space-y-4">
                        <h2 class="text-2xl font-medium text-gray-800 md:text-3xl">1. Create Chief Warden(s)</h2>
                        <p class="text-sm text-gray-500">Add one or more chief wardens to lead the system. This is the only required step. Data is separated by gender: each chief warden manages the wardens, hostels and students of their own gender, so add one for every gender you need.</p>
                        <form onsubmit="submitSuperAdmins(); return false;" class="w-full space-y-6" novalidate>
                            <input type="hidden" name="<?= $this->csrfFieldName() ?>" value="<?= $this->csrfToken() ?>">
                            <div id="super-admin-list" class="space-y-6"></div>
                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <button type="button" onclick="addSuperAdminRow()" class="px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700">
                                    Add another chief warden
                                </button>
                                <button type="submit" class="w-full px-6 py-3 text-white transition duration-300 bg-blue-600 rounded-lg shadow-lg sm:w-auto hover:bg-blue-700">
                                    Next
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Step 2: Create Institution -->
                    <div id="step2" class="hidden w-full p-2 space-y-4">
                        <h2 class="text-2xl font-medium text-gray-800 md:text-3xl">2. Create Institution</h2>
                        <p class="text-sm text-gray-500">Enter the institution details. This step is optional and can be completed later.</p>
                        <form onsubmit="submitInstitution(); return false;" class="w-full space-y-6" novalidate>
                            <input type="hidden" name="<?= $this->csrfFieldName() ?>" value="<?= $this->csrfToken() ?>">
                            <div class="space-y-4">
                                <label class="block space-y-1">
                                    <span class="text-sm font-medium text-gray-700">Institution name</span>
                                    <input id="institution-name" type="text" autocomplete="organization" placeholder="e.g. St. Joseph's College" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                </label>
                                <label class="block space-y-1">
                                    <span class="text-sm font-medium text-gray-700">Institution address</span>
                                    <input id="institution-address" type="text" autocomplete="street-address" placeholder="Street, city" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                </label>
                                <label class="block space-y-1">
                                    <span class="text-sm font-medium text-gray-700">Institution type</span>
                                    <select id="institution-type" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                                        <option value="college">College</option>
                                        <option value="university">University</option>
                                    </select>
                                </label>
                            </div>
                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <button type="button" onclick="skipInstitution()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">
                                    Skip for now
                                </button>
                                <button type="submit" class="w-full px-6 py-3 text-white transition duration-300 bg-blue-600 rounded-lg shadow-lg sm:w-auto hover:bg-blue-700">
                                    Next
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Step 3: Create Wardens -->
                    <div id="step3" class="hidden w-full p-2 space-y-4">
                        <h2 class="text-2xl font-medium text-gray-800 md:text-3xl">3. Create Wardens</h2>
                        <p class="text-sm text-gray-500">Add one or more wardens who will manage hostels. Each warden must have the same gender as one of the chief wardens. This step is optional. Leave the form blank or skip it to add wardens later.</p>
                        <form onsubmit="submitWardens(); return false;" class="w-full space-y-6" novalidate>
                            <input type="hidden" name="<?= $this->csrfFieldName() ?>" value="<?= $this->csrfToken() ?>">
                            <div id="warden-list" class="space-y-6"></div>
                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex flex-wrap items-center justify-center gap-3">
                                    <button type="button" onclick="addWardenRow()" class="px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700">
                                        Add another warden
                                    </button>
                                    <button type="button" onclick="skipWardens()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">
                                        Skip for now
                                    </button>
                                </div>
                                <button type="submit" class="w-full px-6 py-3 text-white transition duration-300 bg-blue-600 rounded-lg shadow-lg sm:w-auto hover:bg-blue-700">
                                    Next
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Step 4: Create Hostels -->
                    <div id="step4" class="hidden w-full p-2 space-y-4">
                        <h2 class="text-2xl font-medium text-gray-800 md:text-3xl">4. Create Hostels</h2>
                        <p class="text-sm text-gray-500">Add hostels and assign wardens. Gents hostels need a male warden and ladies hostels need a female warden. This step is optional.</p>
                        <div id="hostel-no-wardens" class="hidden p-4 text-sm border-l-4 rounded-md text-amber-800 border-amber-400 bg-amber-50">
                            Every hostel needs an assigned warden, and no wardens were added in step 3.
                            You can <button type="button" onclick="goToWardens()" class="font-medium underline hover:text-amber-900">go back and add wardens</button>,
                            or finish now and create hostels later from Settings.
                        </div>
                        <form onsubmit="finishSetup(); return false;" class="w-full space-y-6" novalidate>
                            <input type="hidden" name="<?= $this->csrfFieldName() ?>" value="<?= $this->csrfToken() ?>">
                            <div id="hostel-list" class="space-y-6"></div>
                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div id="hostel-actions" class="flex flex-wrap items-center justify-center gap-3">
                                    <button type="button" onclick="addHostelRow()" class="px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700">
                                        Add another hostel
                                    </button>
                                    <button type="button" id="skip-hostels-btn" onclick="skipHostels()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800 disabled:opacity-50 disabled:cursor-not-allowed">
                                        Skip for now
                                    </button>
                                </div>
                                <button type="submit" id="finish-setup-btn" class="inline-flex items-center justify-center w-full gap-2 px-6 py-3 text-white transition duration-300 bg-blue-600 rounded-lg shadow-lg sm:w-auto hover:bg-blue-700 disabled:opacity-60 disabled:cursor-wait">
                                    <i class="hidden fa-solid fa-spinner fa-spin" aria-hidden="true" data-spinner></i>
                                    <span data-label>Finish Setup</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="setup-complete" class="hidden w-full max-w-3xl mx-auto text-center">
            <div class="w-full p-6 py-12 sm:p-8 md:py-16">
                <div class="space-y-8">
                    <div class="space-y-4 text-center">
                        <div class="flex items-center justify-center">
                            <div class="flex items-center justify-center w-12 h-12 text-white bg-green-600 rounded-full shadow-sm">
                                <span class="text-xl font-semibold" aria-hidden="true">✓</span>
                            </div>
                        </div>
                        <h2 class="text-3xl font-semibold text-gray-800 md:text-4xl">Setup completed</h2>
                        <p class="text-base text-gray-600">You’re ready to go.</p>
                    </div>
                    <p class="text-sm text-gray-500 md:text-base text-start">
                        Your workspace is ready. From the dashboard add students, manage academics, hostels, wardens, assignments and system settings, then handle outpass requests. Configure verifiers for automated check-in/out logs.
                    </p>
                    <div class="p-4 border-l-4 border-blue-400 rounded-md bg-blue-50 text-start">
                        <p class="text-sm text-blue-700 md:text-base">
                            Next step: Sign in to add students, configure verifiers and complete optional setup in Settings for outpass rules, residence (hostels/wardens/assignments) and academics (years/institutions/programs).
                        </p>
                    </div>
                    <div class="flex items-center justify-center">
                        <a href="<?= $this->urlFor('auth.login') ?>" class="inline-flex items-center justify-center px-6 py-3 text-white transition duration-300 bg-blue-600 rounded-lg shadow-lg hover:bg-blue-700">
                            Proceed to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<template id="super-admin-template">
    <div class="p-4 space-y-4 border border-gray-200 rounded-lg super-admin-row">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700">Chief Warden</h3>
            <button type="button" class="text-xs text-red-500 remove-row hover:text-red-700">Remove</button>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Full name</span>
                <input data-field="name" type="text" autocomplete="name" placeholder="Full name" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Email</span>
                <input data-field="email" type="email" autocomplete="email" placeholder="name@example.com" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Phone number</span>
                <input data-field="phone" type="tel" autocomplete="tel" placeholder="Phone number" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Password</span>
                <input data-field="password" type="password" autocomplete="new-password" minlength="8" placeholder="At least 8 characters" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Gender</span>
                <select data-field="gender" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </label>
        </div>
    </div>
</template>

<template id="warden-template">
    <div class="p-4 space-y-4 border border-gray-200 rounded-lg warden-row">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700">Warden</h3>
            <button type="button" class="text-xs text-red-500 remove-row hover:text-red-700">Remove</button>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Warden name</span>
                <input data-field="name" type="text" autocomplete="off" placeholder="Warden name" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Warden email</span>
                <input data-field="email" type="email" autocomplete="off" placeholder="warden@example.com" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Phone number</span>
                <input data-field="phone" type="tel" autocomplete="off" placeholder="Phone number" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Gender</span>
                <select data-field="gender" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Select gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </label>
        </div>
    </div>
</template>

<template id="hostel-template">
    <div class="p-4 space-y-4 border border-gray-200 rounded-lg hostel-row">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700">Hostel</h3>
            <button type="button" class="text-xs text-red-500 remove-row hover:text-red-700">Remove</button>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Hostel name</span>
                <input data-field="name" type="text" autocomplete="off" placeholder="Hostel name" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Hostel category</span>
                <input data-field="category" type="text" autocomplete="off" placeholder="e.g. First year" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Hostel type</span>
                <select data-field="type" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Select hostel type</option>
                    <option value="gents">Gents Hostel</option>
                    <option value="ladies">Ladies Hostel</option>
                </select>
            </label>
            <label class="block space-y-1">
                <span class="text-sm font-medium text-gray-700">Assigned warden</span>
                <select data-field="assigned_warden" class="w-full px-4 py-3 transition border border-gray-300 rounded-lg warden-select focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled selected>Assign warden</option>
                </select>
            </label>
        </div>
    </div>
</template>
