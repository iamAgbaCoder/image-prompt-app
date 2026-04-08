<?php
/**
 * Image Prompt App - Single File PHP Application
 * 
 * This application allows users to enter an image prompt and displays
 * a dynamic placeholder image based on that prompt.
 * 
 * @author Favour Bamgboye
 * @version 1.0.0
 */

// Initialize variables
$prompt = '';
$imageUrl = '';
$isSubmitted = false;
$error = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isSubmitted = true;

    // Capture and sanitize input
    $prompt = isset($_POST['image_prompt']) ? trim($_POST['image_prompt']) : '';

    // Basic Validation
    if (empty($prompt)) {
        $error = "Please enter a prompt to generate an image.";
    } else {
        // Encode the prompt for the placeholder URL
        $encodedPrompt = urlencode($prompt);
        // Using dynamic placeholder service
        $imageUrl = "https://via.placeholder.com/600x400/6366f1/ffffff?text=" . $encodedPrompt;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Image Prototyper | Generate from Prompt</title>

    <!-- Meta Tags for SEO -->
    <meta name="description"
        content="A simple yet powerful tool to visualize your image prompts using dynamic placeholders.">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            --card-bg: rgba(255, 255, 255, 0.05);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .app-container {
            width: 100%;
            max-width: 700px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        h1 {
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 8px;
            background: linear-gradient(to right, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            color: var(--text-muted);
            margin-bottom: 32px;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            padding: 14px 20px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.3);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
            color: white;
        }

        .btn-generate {
            background: var(--primary-color);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-generate:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
        }

        .btn-generate:active {
            transform: translateY(0);
        }

        .result-section {
            margin-top: 40px;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .image-preview-wrapper {
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        .image-preview-wrapper img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }

        .image-preview-wrapper:hover img {
            transform: scale(1.02);
        }

        .prompt-badge {
            display: inline-block;
            background: rgba(99, 102, 241, 0.15);
            color: #a5b4fc;
            padding: 6px 16px;
            border-radius: 99px;
            font-size: 0.9rem;
            margin-bottom: 12px;
            font-weight: 500;
        }

        #loading-state {
            display: none;
        }

        .spinner-custom {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
            display: inline-block;
            vertical-align: middle;
            margin-right: 8px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .error-message {
            color: #fda4af;
            background: rgba(225, 29, 72, 0.1);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border-left: 4px solid #e11d48;
        }
    </style>
</head>

<body>

    <div class="app-container">
        <div class="glass-card">
            <header class="text-center">
                <h1>AI Image Designer</h1>
                <p class="subtitle">Enter a vision, see it rendered instantly.</p>
            </header>

            <?php if ($error): ?>
                <div class="error-message">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form id="promptForm" method="POST" action="">
                <div class="mb-4">
                    <label for="image_prompt" class="form-label d-none">Prompt</label>
                    <input type="text" class="form-control" id="image_prompt" name="image_prompt"
                        placeholder="e.g. A futuristic cyberpunk city at neon sunset..."
                        value="<?php echo htmlspecialchars($prompt); ?>" required>
                </div>

                <button type="submit" class="btn-generate" id="submitBtn">
                    <span id="btn-text">Generate Image</span>
                    <span id="loading-state">
                        <span class="spinner-custom"></span> Generating...
                    </span>
                </button>
            </form>

            <?php if ($isSubmitted && empty($error)): ?>
                <div class="result-section">
                    <span class="prompt-badge">Your Prompt</span>
                    <h3 class="h5 mb-4 text-white">"<?php echo htmlspecialchars($prompt); ?>"</h3>

                    <div class="text-start">
                        <small class="text-muted text-uppercase fw-bold"
                            style="font-size: 0.7rem; letter-spacing: 0.1em;">Generated Image Preview</small>
                    </div>

                    <div class="image-preview-wrapper">
                        <img src="<?php echo $imageUrl; ?>"
                            alt="Generated preview for: <?php echo htmlspecialchars($prompt); ?>">
                    </div>

                    <div class="mt-4">
                        <p class="text-muted small">
                            <i class="bi bi-info-circle"></i> This is a concept preview.
                            The actual AI render pipeline would process this prompt on our GPU cluster.
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <footer class="text-center mt-4">
            <p style="color: rgba(255,255,255,0.3); font-size: 0.8rem;">
                &copy; <?php echo date('Y'); ?> Image AI • Powered by PHP
            </p>
        </footer>
    </div>

    <!-- Loading State Script -->
    <script>
        document.getElementById('promptForm').addEventListener('submit', function (e) {
            const btnText = document.getElementById('btn-text');
            const loadingState = document.getElementById('loading-state');
            const submitBtn = document.getElementById('submitBtn');
            const promptInput = document.getElementById('image_prompt');

            if (promptInput.value.trim() !== "") {
                btnText.style.display = 'none';
                loadingState.style.display = 'inline-block';
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.8';
                submitBtn.style.cursor = 'not-allowed';
            }
        });
    </script>

</body>

</html>