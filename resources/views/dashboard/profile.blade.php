@extends('layout-new.main')
@section('page-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">

<link rel="stylesheet" href="{{ asset('assets/css/profile-setup.css?version=1.0.0') }}">
<link rel="stylesheet" href="{{ asset('assets/css/cropme.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/profile-complete.css?version=1.0.1') }}">

<style>
    /* .profile-container {
        text-align: center;
        position: relative;
    }

    .profile-header {
        margin-bottom: 20px;
    }

    .profile-header h1 {
        font-size: 24px;
        font-weight: bold;
        margin: 0;
    }

    .profile-photo {
        margin: 20px auto;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        color: #888;
        position: relative;
    }

    .profile-photo p {
        margin: 0;
    }

    .profile-photo-caption {
        color: #00a0c6;
        font-size: 14px;
        margin-top: 10px;
    }

    .edit-icon {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #4b0082;
        color: white;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .edit-button {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #4b0082;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 10px 15px;
        cursor: pointer;
    }

    .basic-info {
        text-align: left;
        margin-top: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        display: none;
    }

    .basic-info.active {
        display: block;
    }

    .basic-info h2 {
        font-size: 18px;
        color: #00a0c6;
        margin: 0 0 15px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .info-row div {
        flex: 1;
        margin-right: 10px;
        min-width: 45%;
    }

    .info-row div:last-child {
        margin-right: 0;
    }

    .info-label {
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 14px;
        color: #333;
    }

    .edit-form {
        margin-top: 20px;
        text-align: left;
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        display: none;
    }

    .edit-form.active {
        display: block;
    }

    .edit-form h2 {
        font-size: 18px;
        color: #00a0c6;
        margin: 0 0 15px;
    }

    .form-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .form-row div {
        flex: 1;
        margin-right: 10px;
        min-width: 45%;
    }

    .form-row div:last-child {
        margin-right: 0;
    }

    .form-row label {
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 5px;
        display: block;
    }

    .form-row input {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .form-actions button {
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    .form-actions .cancel-button {
        background: #fff;
        color: #4b0082;
        border: 1px solid #4b0082;
    }

    .form-actions .save-button {
        background: #4b0082;
        color: white;
    }

    @media (max-width: 768px) {
        .form-row div {
            min-width: 100%;
            margin-bottom: 15px;
        }

        .info-row div {
            min-width: 100%;
            margin-bottom: 15px;
        }
    } */
</style>
<style>
    /* * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: system-ui, -apple-system, sans-serif;
    }

    body {
        background-color: #f5f5f5;
        min-height: 100vh;
        padding: 20px;
    } */

    .container {
        max-width: 1200px;
        margin: 0 auto;

        form {
            padding: 0px 25px;
        }
    }

    h1 {
        text-align: center;
        font-size: 30px;
        font-weight: 600;
        margin-bottom: 2rem;
    }

    .profile-photo-container {
        text-align: center;
        margin-bottom: 2rem;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 15px;
    }

    .profile-photo {
        width: 100%;

    }

    .select-image {
        background: rgba(209, 209, 209, 0.67);
        padding: 5px 40px;
        border-radius: 5px;
        font-weight: 500;
        color: rgb(0 0 0 / 55%);
    }

    .profile-photo img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
    }

    .edit-icon {
        background: #2A4089;
        color: white;
        font-size: 18px;
        height: 48px;
        width: 78px;
        padding: 12px 24px;
        border-radius: 14px;
        cursor: pointer;
        outline: none;
        border: none;
    }

    .profile-photo-text {
        margin-top: 1rem;
        color: #00BDD6;
        font-weight: 500;
        font-size: 20px;
        width: fit-content;
    }

    .form-container {
        background: white;
        padding: 20px 40px;
        border-radius: 20px;
        max-width: 1120px;
        margin: 0 auto;
        border: 1px solid #cce;
    }

    .section-title {
        color: #00BDD6;
        font-size: 24px;
        margin-bottom: 4rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;

        h4 {
            font-size: 18px;
            font-weight: 500;
        }
    }

    .form-group label {
        font-size: 16px;
        color: rgba(102, 102, 102, 0.56);
    }

    .form-group input {
        padding: 15px;
        border: 1px solid #1c3880;
        border-radius: 14px;
        font-size: 16px;
        outline: none;

    }

    .form-group input[readonly] {
        padding: 15px;
        border: 1px solid #cce;
        border-radius: 14px;
        font-size: 16px;
        color: #8f8fb1;
        outline: none;
        cursor: not-allowed;
    }

    .button-container {
        display: flex;
        justify-content: space-between;
        margin-top: 4rem;
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-size: 1rem;
        cursor: pointer;
        border: none;
    }

    .btn-cancel {
        background: transparent;
        border: 1px solid #46348C;
        color: #46348C;
        border-radius: 14px;
        font-size: 16px;
        font-weight: 500;
    }

    .btn-save {
        background: #2A4089;
        color: white;
        padding: 12px 24px;
        border-radius: 14px;
        font-size: 16px;
        font-weight: 500;
    }
</style>
@endsection
@section('main')
<main class="dashboard">
    <div class="container-fluid mt-96">
        <div class="row">
            @include('components.sidebar')
            @include('components.profile')
        </div>
    </div>
</main>
@endsection

@section('page-js')
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<!-- jQuery first, then Tether, then Bootstrap JS. -->
<script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
<script>
    function toggleEditForm() {
        const basicInfo = document.getElementById('basicInfo');
        const editForm = document.getElementById('editForm');

        if (editForm.style.display === 'none' || editForm.style.display === '') {
            editForm.style.display = 'block';
            basicInfo.style.display = 'none';
        } else {
            editForm.style.display = 'none';
            basicInfo.style.display = 'block';
        }
    }
    $('#editableForm').hide();
    $('#readableForm').show();
    $('.editProfileBtn').on('click', () => {
        $('#editableForm').show();
        $('#readableForm').hide();
    })
    $('.btn-cancel').on('click', () => {
        $('#editableForm').hide();
        $('#readableForm').show();
    })
    // Initialize state
    document.getElementById('editForm').style.display = 'none';
    document.getElementById('basicInfo').style.display = 'block';

    // ===select Image=====///

    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            console.log(reader)

            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection