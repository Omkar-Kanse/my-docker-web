<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Docker Pro Site</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; border-top: 5px solid #2496ed; }
        h1 { color: #2496ed; }
        .status { background: #e7f3ff; color: #2496ed; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Docker Deployment v2.0 🚀</h1>
        <p>This page was updated locally and pushed to EC2.</p>
        <p class="status">Server Status: Online</p>
        <p>Current Time: <?php echo date('H:i:s'); ?></p>
    </div>
</body>
</html>