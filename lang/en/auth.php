<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',


    'login_title' => 'Welcome Back!',
    'login_subtitle' => 'Please sign in to continue.',
    'email_phone' => 'Email address / Phone number',
    'password' => 'Password',
    'remember_me' => 'Remember me',
    'forgot_password' => 'Forgot password?',
    'sign_in' => 'Sign In',
    'no_account' => "Don't have an account?",
    'sign_up' => 'Sign up',





    'title' => 'Create Your Account',
    'subtitle' => 'Join us and start your journey.',
    'name' => 'Full Name',
    'email' => 'Email address ',
    'password_confirmation' => 'Confirm Password',
    'submit' => 'Create Account',
    'already_have_account' => 'Already have an account?',
    'The provided credentials do not match our records.' => 'The provided credentials do not match our records.',

    'subject_welcome' => 'Welcome to our platform!',
    'greeting' => 'Hello :name,',
    'body' => 'Thank you for registering. We’re excited to have you!',
    'WelcomeUserMail' => 'Welcome to our platform!',





    'full_name' => [
        'required' => 'The full name field is required.',
        'max' => 'The full name must not exceed 255 characters.',
        'min'      => 'The name must be at least 5 characters.',
        'regex' => 'The full name should only contain letters and spaces.',
    ],
    'email' => [
        'required' => 'The email field is required.',
        'email' => 'The email must be a valid email address.',
        'regex' => 'The email contains invalid characters.',
        'max' => 'The email must not exceed 255 characters.',
    ],
    'password' => [
        'required' => 'The password field is required.',
        'regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        'min' => 'The password must be at least 8 characters.',
        'max' => 'The password must not exceed 30 characters.',
    ],
    'date_of_birth' => [
        'required' => 'The birth date field is required.',
        'date' => 'The birth date must be a valid date.',
    ],
    'gender' => [
        'required' => 'The gender field is required.',
        'in' => 'The gender must be either male or female.',
    ],


    'full_name' => [
        'required' => 'The full name field is required.',
        'string' => 'The full name must be a string.',
        'max' => 'The full name must not exceed 255 characters.',
    ],
    'email' => [
        'required' => 'The email field is required.',
        'email' => 'The email must be a valid email address.',
        'unique' => 'This email has already been registered.',
    ],
    'password' => [
        'required' => 'The password field is required.',
        'min' => 'The password must be at least 8 characters.',
        'max' => 'The password must not exceed 30 characters.',
        'regex' => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
    ],
    'date_of_birth' => [
        'required' => 'The birth date field is required.',
        'date' => 'The birth date must be a valid date.',
        'before' => 'The birth date must be in the past.',
    ],
    'stage_id' => [
        'required' => 'The stage field is required.',
        'exists' => 'The selected stage is invalid.',
    ],
    'curriculum_id' => [
        'required' => 'The curriculum field is required.',
        'exists' => 'The selected curriculum is invalid.',
    ],
    'gender' => [
        'in' => 'The selected gender is invalid.',
    ],


    'email' => [
        'required' => 'The email field is required.',
        'email' => 'The email must be a valid email address.',
        'regex' => 'The email contains invalid characters.',
        'max' => 'The email must not exceed 255 characters.',
    ],
    'password' => [
        'required' => 'The password field is required.',
        'regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        'min' => 'The password must be at least 8 characters.',
        'max' => 'The password must not exceed 30 characters.',
    ],
    'policy' => [
        'required' => 'You must accept the terms.',
        'accepted' => 'You must accept the terms to continue.',
    ],





    'name' => [
        'required' => 'The name field is required.',
        'string' => 'The name must be a string.',
        'max' => 'The name must not exceed 255 characters.',
    ],
    'email' => [
        'required' => 'The email field is required.',
        'email' => 'The email must be a valid email address.',
        'unique' => 'This email is already taken.',
        'max' => 'The email must not exceed 255 characters.',
    ],
    'phone' => [
        'required' => 'The phone field is required.',
        'min' => 'The phone number must be at least 8 digits.',
        'max' => 'The phone number must not exceed 20 digits.',
        'string' => 'The phone must be a string.',
    ],
    'password' => [
        'required' => 'The password field is required.',
        'min' => 'The password must be at least 8 characters.',
        'confirmed' => 'Password confirmation does not match.',
        'string' => 'The password must be a string.',
    ],

    'email' => [
        'required' => 'The email field is required.',
        'email'    => 'The email must be a valid email address.',
        'unique'   => 'This email is already taken.',
        'regex'    => 'The email contains invalid characters.',
        'max'      => 'The email must not exceed 255 characters.',
    ],
    'password' => [
        'required' => 'The password field is required.',
        'min'      => 'The password must be at least 6 characters.',
        'max'      => 'The password must not exceed 50 characters.',
    ],








    'otp' => [
        'required' => 'Please enter the verification code.',
        'numeric'  => 'The verification code must be a number.',
        'digits'   => 'The verification code must be exactly 6 digits.',
    ],

    'name' => [
        'required' => 'The first name is required.',
        'string'   => 'The first name must be a string.',
        'min'      => 'The first name must be at least 3 characters.',
    ],
    'lname' => [
        'required' => 'The last name is required.',
        'string'   => 'The last name must be a string.',
        'min'      => 'The last name must be at least 3 characters.',
    ],
    'phone' => [
        'required' => 'The phone number is required.',
        'regex'    => 'The phone number format is invalid.',
    ],
    'gender' => [
        'required' => 'The gender field is required.',
    ],
    'role_id' => [
        'required' => 'The role field is required.',
    ],
    'country_id' => [
        'required' => 'The country field is required.',
    ],
    'identity_file' => [
        'required' => 'The identity file is required.',
        'image'    => 'The identity file must be an image.',
        'mimes'    => 'Allowed file types: jpg, jpeg, png, gif.',
        'max'      => 'The identity file must not exceed 2MB.',
    ],






    'experiences' => [
        '*.type.required'        => 'Please select the experience type.',
        '*.name.required'        => 'Please enter the experience name.',
        '*.description.required' => 'Please enter the experience description.',
        '*.start_date.required'  => 'Please enter the start date of the experience.',
        '*.end_date.required'    => 'Please enter the end date of the experience.',
        '*.file.required'        => 'Please attach the experience file.',
        '*.file.mimes'           => 'The file must be one of the following types: pdf, doc, docx, jpg, jpeg, png.',
        '*.file.max'             => 'The file size must not exceed 2MB.',
    ],


    'inputs' => [
        'stage_id' => [
            'required' => 'Please select the stage.',
            'exists'   => 'The selected stage does not exist.',
        ],
        'curriculum_id' => [
            'required' => 'Please select the curriculum.',
            'exists'   => 'The selected curriculum does not exist.',
        ],
        'subject_id' => [
            'required' => 'Please select the subject.',
            'exists'   => 'The selected subject does not exist.',
        ],
        'lang_id' => [
            'required' => 'Please select the language.',
        ],
    ],



    'bank_owner' => [
        'required' => 'Please enter the account owner\'s name.',
        'string'   => 'The account owner\'s name must be a valid string.',
        'min'      => 'The account owner\'s name must be at least 3 characters.',
    ],
    'card_bank_number' => [
        'required' => 'Please enter the bank account number.',
        'string'   => 'The bank account number must be a valid string.',
        'min'      => 'The bank account number must be 16 digits.',
        'max'      => 'The bank account number must not exceed 16 digits.',
    ],
    'bank_name' => [
        'required' => 'Please enter the bank name.',
        'string'   => 'The bank name must be a valid string.',
        'min'      => 'The bank name must be at least 3 characters.',
    ],

    'otp' => [
        'required' => 'Please enter the verification code.',
        'numeric'  => 'The verification code must be numeric.',
        'digits'   => 'The verification code must be exactly 6 digits.',
    ],

    'invalid_otp' => 'The verification code is invalid.',



    'register_email'   => 'Register Email',
    'verification_code' => 'Verification Code',
    'personal_info'    => 'Personal Information',
    'topics'           => 'Topics',
    'profile_media'    => 'Profile Media',
    'cv'               => 'Curriculum Vitae',
    'confirmation'     => 'Confirmation',






    'register_as_teacher'      => 'Register as a Teacher',
    'register_as_teacher_desc' => 'Start creating your teacher profile. Your progress will be saved as you complete each section. You can return anytime to finish registration.',
    'email'                    => 'Email',
    'email_placeholder'        => 'Write your email',
    'password'                 => 'Password',
    'send_verification_link'   => 'Send email verification link and OTP',
    'loading'                  => 'Loading...',
    'verify_email'             => 'Verify Your Email',
    'verify_email_desc'        => 'A link and verification code will be sent to your email within 60 seconds. Please check it and continue registration.',
    'resend'                   => 'Resend',
    'sending'                  => 'Sending...',
    'too_many_attempts'        => 'You have exceeded the maximum attempts this hour. Please try again later.',
    'confirm'                  => 'Confirm',
    'remaining_attempts'       => 'Remaining attempts:',


    'register_as_teacher' => 'Register as Teacher',
    'start_teacher_profile' => 'Start creating your teacher profile. Your progress will be saved as you complete each section. You can return anytime to finish registration.',
    'first_name_ar' => 'First Name (Arabic)',
    'last_name' => 'Last Name',
    'phone_number' => 'Phone Number',
    'email' => 'Email',
    'gender' => 'Gender',
    'choose' => 'Choose',
    'male' => 'Male',
    'female' => 'Female',
    'role' => 'Role',
    'teacher' => 'Teacher',
    'country' => 'Country of Residence',
    'nationality' => 'Nationality',
    'identity_file' => 'Identity File',
    'no_file_chosen' => 'No file chosen',
    'save_data' => 'Save Data',
    'saving' => 'Saving...',
    'Profile Picture' => 'Profile Picture',
    'Enhance your professional profile with a recent profile picture, an introduction video, and a short bio.' => 'Enhance your professional profile with a recent profile picture, an introduction video, and a short bio.',
    'Teaches' => 'Teaches',
    'Speaks' => 'Speaks',
    'Upload Picture' => 'Upload Picture',
    'Different Sizes' => 'Different Sizes',
    'Introduction Video' => 'Introduction Video',
    'Bio' => 'Bio',
    'Add a brief description, your work experience, and key strengths as a professional' => 'Add a brief description, your work experience, and key strengths as a professional',
    'Your photo requirements' => 'Your photo requirements',
    'You must look forward' => 'You must look forward',
    'The photo must show face and shoulders' => 'The photo must show face and shoulders',
    'You must look centered and straight' => 'You must look centered and straight',
    'Make sure your eyes and face are fully visible (except for religious necessities)' => 'Make sure your eyes and face are fully visible (except for religious necessities)',
    'Avoid showing anyone else in the picture' => 'Avoid showing anyone else in the picture',
    'Use a high-resolution color photo without filters' => 'Use a high-resolution color photo without filters',
    'Avoid logos or contact information' => 'Avoid logos or contact information',
    'Save Data' => 'Save Data',
    'Saving...' => 'Saving...',
    'Previous' => 'Previous',

    'register_as_teacher' => 'Register as a Teacher',
    'register_as_teacher_desc' => 'Start creating your teacher profile. Your progress will be saved as you complete each section. You can return anytime to finish registration.',

    'experience_type' => 'Experience Type',
    'experience_type_placeholder' => 'Experience Type',

    'organization_name' => 'Educational Organization',
    'organization_name_placeholder' => 'Educational Organization',

    'description' => 'Description',
    'description_placeholder' => 'Add a brief description, your work experience, and key strengths as a professional',

    'start_year' => 'Start Year',
    'end_year' => 'End Year',

    'credentials_text' => 'Add your credentials by including educational experience and resume',

    'upload_certificate' => 'Upload Certificate',

    'add_certificate' => 'Add Another Certificate',

    'save_data' => 'Save Data',
    'saving' => 'Saving...',
    'previous' => 'Previous',
    'account_holder' => 'Account Holder Name',
    'bank_name' => 'Bank Name',
    'bank_name' => 'Bank Name',
    'save' => 'Save Data',
    'saving' => 'Saving...',
    'previous' => 'Previous',

    'payment' => [
        'title' => 'Payment Information',
        'description' => 'We use this information to transfer your earnings securely and on time. All data is encrypted and not shared with any third party.',
        'account_holder' => 'Account Holder Name',
        'card_number' => 'Bank Card Number',
        'bank_name' => 'Bank Name',
        'save' => 'Save Data',
        'saving' => 'Saving...',
        'previous' => 'Previous',
    ],

    'finish' => [
        'title' => 'Thank You!',
        'description' => 'Thank you! Your profile has been submitted for review. We will notify you via email within 2–3 business days after approval of your profile.',
        'submit' => 'Submit Final Profile',
        'sending' => 'Sending...',
    ],


    'email' => [
        'required' => 'The email address is required.',
        'email'    => 'Please enter a valid email address.',
        'max'      => 'The email may not be greater than 255 characters.',
        'regex'    => 'Invalid email format.',
    ],

    'password' => [
        'required' => 'The password is required.',
        'regex'    => 'The password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
        'min'      => 'The password must be at least 8 characters.',
        'max'      => 'The password may not be greater than 30 characters.',
    ],

    'policy' => [
        'required' => 'You must accept the terms and conditions.',
        'accepted' => 'The terms and conditions must be accepted.',
    ],

    'email_label' => 'Email Address',
    'password_label' => 'Password',
    'remember_me' => 'Remember Me',
    'login' => 'Login',
    'register' => 'Register',
    'forgot_password' => 'Forgot Password?',
    'reset_password' => 'Reset Password',

    'register_as_teacher' => 'Register as a Teacher',
    'register_teacher_description' => 'Start creating your teacher profile. Your progress will be saved as you complete each section. You can return at any time to complete the registration.',
    'delete' => 'Delete',
    'select_stage' => 'Select Grade Level',
    'select_curriculum' => 'Select Curriculum',
    'select_subject' => 'Select Subject',
    'select_language' => 'Select Language',
    'choose' => 'Choose',
    'add_new' => 'Add New',
    'save_data' => 'Save Data',
    'saving' => 'Saving...',
    'previous' => 'Previous',
    'register_as_teacher' => 'Register as a Teacher',
    'register_teacher_description' => 'Start creating your teacher profile. Your progress will be saved as you complete each section. You can return at any time to complete registration.',
    'delete' => 'Delete',
    'select_stage' => 'Select Grade Level',
    'select_curriculum' => 'Select Curriculum',
    'select_subject' => 'Select Subject',
    'select_language' => 'Select Language',
    'choose' => 'Choose',
    'add_new' => 'Add New',
    'save_data' => 'Save Data',
    'saving' => 'Saving...',
    'previous' => 'Previous',

    'Profile Picture' => 'Profile Picture',
    'Enhance your professional profile with a recent profile picture, an introduction video, and a short bio.' => 'Enhance your professional profile with a recent profile picture, an introduction video, and a short bio.',
    'Upload Picture' => 'Upload Picture',
    'Different Sizes' => 'Different Sizes',
    'Introduction Video' => 'Introduction Video',
    'Bio' => 'Bio',
    'Add a brief description, your work experience, and key strengths as a professional' => 'Add a brief description, your work experience, and key strengths as a professional.',
    'Your photo requirements' => 'Your photo requirements',
    'You must look forward' => 'You must look forward',
    'The photo must show face and shoulders' => 'The photo must show face and shoulders',
    'You must look centered and straight' => 'You must look centered and straight',
    'Make sure your eyes and face are fully visible (except for religious necessities)' => 'Make sure your eyes and face are fully visible (except for religious necessities)',
    'Avoid showing anyone else in the picture' => 'Avoid showing anyone else in the picture',
    'Use a high-resolution color photo without filters' => 'Use a high-resolution color photo without filters',
    'Avoid logos or contact information' => 'Avoid logos or contact information',
    'Save Data' => 'Save Data',
    'Saving...' => 'Saving...',
    'Previous' => 'Previous',
    'Teaches' => 'Teaches',
    'Speaks' => 'Speaks',
    'bio.required' => 'The bio is required.',
    'bio.min' => 'The bio must be at least 10 characters.',
    'bio.max' => 'The bio should be less than 1000 characters.',

    'register_as_teacher' => 'Register as a Teacher',
    'register_as_teacher_desc' => 'Provide your teaching experience and credentials.',

    // Experience Fields
    'experience_type' => 'Experience Type',
    'experience_type_placeholder' => 'Enter the type of experience (e.g., Teaching, Tutoring)',
    'organization_name' => 'Organization Name',
    'organization_name_placeholder' => 'Enter the institution or organization',
    'description' => 'Description',
    'description_placeholder' => 'Describe your role and responsibilities',
    'start_year' => 'Start Date',
    'end_year' => 'End Date',
    'credentials_text' => 'Upload your certificates or credentials here.',
    'upload_certificate' => 'Upload Certificate',
    'add_certificate' => 'Add Another Certificate',

    // Actions
    'save_data' => 'Save Data',
    'saving' => 'Saving...',
    'previous' => 'Previous',

    // Validation Keys (for cleaner messages)
    'experiences.*.type.required' => 'The experience type is required.',
    'experiences.*.name.required' => 'The organization name is required.',
    'experiences.*.start_date.required' => 'The start date is required.',
    'experiences.*.end_date.required' => 'The end date is required.',
    'experiences.*.file.required' => 'The certificate file is required.',
    'experiences.*.description.required' => 'The description is required.',




    'img' => [
        'required' => 'The profile image is required.',
    ],
    'video_link' => [
        'required' => 'The video link is required.',
    ],

    'video_link.url' => 'The video link must be a valid URL.',

    'experiences.*.type.required' => 'The experience type field is required.',
    'experiences.*.name.required' => 'The experience name field is required.',
    'experiences.*.description.required' => 'The experience description field is required.',
    'experiences.*.start_date.required' => 'The start date field is required.',
    'experiences.*.start_date.before_or_equal' => 'The start date must be before or equal to today.',
    'experiences.*.end_date.required' => 'The end date field is required.',
    'experiences.*.end_date.after' => 'The end date must be after the start date.',
    'experiences.*.end_date.before_or_equal' => 'The end date must be before or equal to today.',
    'experiences.*.file.required' => 'The file field is required.',
    'experiences.*.file.mimes' => 'The file format is not supported.',
    'experiences.*.file.max' => 'The file size exceeds the allowed limit.',


    'qualifications_education' => 'Qualifications & Education',

    'bank_account_holder_name' => 'Bank Account Holder Name',
    'bank_account_number'      => 'Bank Account Number or IBAN',
    'bank_name'                => 'Bank Name',
    'swift_code'               => 'SWIFT/BIC Code',
    'currency'                 => 'Currency',
    'select_currency'          => 'Select Currency',
    'optional'                 => 'optional',

    'bank_account_holder_name_required' => 'The bank account holder name is required.',
    'bank_account_number_required'      => 'The bank account number or IBAN is required.',
    'bank_name_required'                => 'The bank name is required.',
    'currency_required'                 => 'Currency selection is required.',
    'register_email' => 'Register Email',
    'verification_code' => 'Verification Code',
    'personal_info' => 'Personal Information',
    'topics' => 'Topics',
    'profile_media' => 'Profile Media',
    'qualifications_education' => 'Qualifications & Education',
    'payment' => [
        'title' => 'Payment',
        'description' => 'Complete registration process',
    ],

    'register_as_teacher' => 'Register as Teacher',
    'register_as_teacher_desc' => 'Join Talamiz platform as a teacher and start your educational journey',
    'email_label' => 'Email',
    'email_placeholder' => 'Enter your email',
    'password_lable' => 'Password',
    'send_verification_link' => 'Send Verification Link',
    'loading' => 'Loading...',

    'verify_email' => 'Verify Your Email',
    'verify_email_desc' => 'Enter the verification code you received on your email',
    'resend' => 'Resend',
    'sending' => 'Sending...',
    'too_many_attempts' => 'Too many attempts',
    'confirm' => 'Confirm',
    'remaining_attempts' => 'Remaining attempts:',

    'start_teacher_profile' => 'Start creating your teacher profile',
    'last_name' => 'Last Name',
    'phone_number' => 'Phone Number',
    'country' => 'Country',
    'nationality' => 'Nationality',
    'choose' => 'Choose',
    'gender' => 'Gender',
    'male' => 'Male',
    'female' => 'Female',
    'role' => 'Role',
    'teacher' => 'Teacher',
    'identity_file' => 'Identity File',
    'no_file_chosen' => 'No file chosen',
    'save_data' => 'Save Data',
    'saving' => 'Saving...',
    'previous' => 'Previous',

    'register_teacher_description' => 'Select the subjects and curricula you want to teach',
    'select_stage' => 'Select Study Stage',
    'select_curriculum' => 'Select Curriculum',
    'select_subject' => 'Select Subject',
    'select_language' => 'Select Language',
    'add_new' => 'Add New',
    'delete' => 'Delete',

    'Profile Picture' => 'Profile Picture',
    'Enhance your professional profile with a recent profile picture, an introduction video, and a short bio.' => 'Enhance your professional profile with a recent profile picture, an introduction video, and a short bio.',
    'Upload Picture' => 'Upload Picture',
    'Different Sizes' => 'Different Sizes',
    'Introduction Video' => 'Introduction Video',
    'Bio' => 'Bio',
    'Add a brief description, your work experience, and key strengths as a professional' => 'Add a brief description, your work experience, and key strengths as a professional',
    'Your photo requirements' => 'Your photo requirements',
    'You must look forward' => 'You must look forward',
    'The photo must show face and shoulders' => 'The photo must show face and shoulders',
    'You must look centered and straight' => 'You must look centered and straight',
    'Make sure your eyes and face are fully visible (except for religious necessities)' => 'Make sure your eyes and face are fully visible (except for religious necessities)',
    'Avoid showing anyone else in the picture' => 'Avoid showing anyone else in the picture',
    'Use a high-resolution color photo without filters' => 'Use a high-resolution color photo without filters',
    'Avoid logos or contact information' => 'Avoid logos or contact information',
    'Save Data' => 'Save Data',
    'Saving...' => 'Saving...',
    'Previous' => 'Previous',

    'experience_type' => 'Experience Type',
    'experience_type_placeholder' => 'e.g., Teaching, Training, etc.',
    'organization_name' => 'Organization Name',
    'organization_name_placeholder' => 'Organization or company name',
    'description' => 'Description',
    'description_placeholder' => 'Describe the experience and tasks',
    'start_year' => 'Start Year',
    'end_year' => 'End Year',
    'credentials_text' => 'Upload your certificates or professional documents',
    'upload_certificate' => 'Upload Certificate',
    'add_certificate' => 'Add Another Certificate',

    'bank_account_number' => 'Bank Account Number',
    'swift_code' => 'SWIFT Code',
    'optional' => 'Optional',
    'currency' => 'Currency',
    'select_currency' => 'Select Currency',

    'finish' => [
        'title' => 'Congratulations!',
        'description' => 'You have successfully completed the registration process',
        'submit' => 'Finish Registration',
        'sending' => 'Sending...',
    ],
];
