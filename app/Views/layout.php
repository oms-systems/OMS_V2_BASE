<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        body {
            position: relative;
            z-index: 0;
        }

        .ci-watermark-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            pointer-events: none;
        }

        .ci-watermark-overlay::before {
            content: "";
            display: block;
            width: 100%;
            height: 100%;
            background-repeat: repeat;
            background-position: center;
            background-size: 250px 250px;
            opacity: 0.15;
        }
    </style>
</head>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const username = "<?= esc(session('user_name') ?? 'User') ?>";

        const canvas = document.createElement("canvas");
        canvas.width = 250;
        canvas.height = 250;

        const ctx = canvas.getContext("2d");
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.translate(canvas.width / 2, canvas.height / 2);
        ctx.rotate(-Math.PI / 4);
        ctx.textAlign = "center";
        ctx.font = "16px Arial";
        ctx.fillStyle = "rgba(0, 0, 0, 0.12)";
        ctx.fillText(username, 0, 0);

        const base64 = canvas.toDataURL("image/png");
        document.querySelector('.ci-watermark-overlay')?.style.setProperty('background-image', `url(${base64})`);
        // checkAttendance();
    });


</script>

<body>
    <!-- <div class="ci-watermark-overlay"></div> -->

    <aside class="sidebar">
        <?= view('sidebar') ?>
    </aside>



    <main class="dashboard-main">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->renderSection('scripts') ?>



</body>

</html>