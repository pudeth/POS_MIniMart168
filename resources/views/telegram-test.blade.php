<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telegram Connection Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fab fa-telegram-plane me-2"></i>Telegram Connection Test</h4>
                    </div>
                    <div class="card-body text-center">
                        <p class="mb-4">Test your Telegram bot connection and SSL configuration.</p>
                        
                        <button id="test-btn" class="btn btn-primary btn-lg" onclick="testTelegram()">
                            <i class="fas fa-paper-plane me-2"></i>Send Test Message
                        </button>
                        
                        <div id="result" class="mt-4"></div>
                        
                        <div class="mt-4 text-start">
                            <h6>Configuration:</h6>
                            <small class="text-muted">
                                <strong>Bot Token:</strong> 8516986555:AAH***<br>
                                <strong>Chat ID:</strong> 1422104780<br>
                                <strong>SSL Verification:</strong> Disabled (for local development)
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function testTelegram() {
            const btn = document.getElementById('test-btn');
            const result = document.getElementById('result');
            const originalHtml = btn.innerHTML;
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Testing...';
            result.innerHTML = '';
            
            fetch('/telegram-test')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    result.innerHTML = `
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Success!</strong> ${data.message}
                        </div>
                    `;
                } else {
                    result.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Failed!</strong> ${data.message}
                        </div>
                    `;
                }
            })
            .catch(err => {
                console.error('Test failed:', err);
                result.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Error!</strong> Connection failed. Check console for details.
                    </div>
                `;
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }
    </script>
</body>
</html>