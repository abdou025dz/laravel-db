<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP 10 : Ajax</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #2c3e50;
            text-align: center;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        /* Border change when an input has an error */
        input.is-invalid {
            border-color: #e74c3c !important;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2) !important;
        }

        /* Target field error message containers */
        .error-feedback {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
            display: none; /* Managed dynamically by jQuery */
        }

        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s ease;
            width: 100%;
            margin-top: 5px;
        }

        button:hover {
            background: #2980b9;
        }

        button:active {
            transform: scale(0.98);
        }

        /* Success Alert Container */
        #success-message {
            margin-top: 20px;
            padding: 12px;
            border-radius: 6px;
            font-size: 14px;
            text-align: center;
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            display: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Contact Form (AJAX)</h2>

        <form id="formulaire">
            <div class="form-group">
                <input type="text" name="name" id="name" placeholder="Votre nom">
                <div class="error-feedback" id="error-name"></div>
            </div>

            <div class="form-group">
                <input type="email" name="email" id="email" placeholder="Votre email">
                <div class="error-feedback" id="error-email"></div>
            </div>

            <button type="submit">Envoyer</button>
        </form>

        <div id="success-message"></div>
    </div>

    <script>
    $('#formulaire').submit(function(e) {
        e.preventDefault();

        // 1. Reset all layouts prior to a fresh submission
        $('.error-feedback').hide().html('');
        $('input').removeClass('is-invalid');
        $('#success-message').hide().html('');

        $.ajax({
            url: '/traitement',
            method: 'POST',
            data: {
                name: $('#name').val(),
                email: $('#email').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(reponse) {
                // Show clean global success message
                $('#success-message').html("Réponse : " + reponse.message).fadeIn();
                $('#formulaire')[0].reset();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    // 2. Assign specific errors to targeted DOM structures
                    if (errors.name) {
                        $('#name').addClass('is-invalid');
                        $('#error-name').html(errors.name[0]).fadeIn();
                    }

                    if (errors.email) {
                        $('#email').addClass('is-invalid');
                        $('#error-email').html(errors.email[0]).fadeIn();
                    }
                } else {
                    alert("Une erreur inattendue est survenue.");
                }
            }
        });
    });
    </script>

</body>
</html>
