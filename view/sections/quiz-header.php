<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>plugins/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->

    <!-- Theme style -->
    <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/adminlte.min.css">
    <!-- bootstrap rtl -->
    <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/bootstrap-rtl.min.css">
    <!-- template rtl version -->
    <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/custom-style.css">

    <style>
        html, body, .container-fluid {
            background: #f8f9fa;
        }
        .full-screen {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .question-card {
            margin-bottom: 1.5rem;
            box-shadow: 0 0 12px rgba(0,0,0,0.05);
            border-radius: .5rem;
            background: #ffffff;
            padding: 1rem 1.5rem;
        }
        .question-title {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.2rem;
            color: #343a40;
        }
        label.custom-radio {
            cursor: pointer;
        }
        label.custom-radio input[type="radio"] {
            margin-left: 0.5rem;
            margin-right: 0;
        }
        button.submit-btn {
            width: 100%;
            font-size: 1.15rem;
            padding: 12px 0;
        }
    </style>
</head>