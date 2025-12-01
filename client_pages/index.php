<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Dashboard Template</title>
    <link rel="shortcut icon" type="image/x-icon" href="../assets/img/favicon.png"/>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />

    <link rel="stylesheet" href="../assets/plugins/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="../assets/plugins/fontawesome/css/fontawesome.min.css"/>

    <link rel="stylesheet" href="../assets/css/feathericon.min.css" />
    <link rel="stylesheet" href="../assets/plugins/morris/morris.css" />
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap-datetimepicker.min.css"/>

    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" href="../../../../ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css"/>

</head>
<body>

  <?php 
    include '../includes/navbar.php';
  ?>





    <script src="../assets/js/jquery-3.5.1.min.js"></script>

    <script src="../assets/js/popper.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/moment.min.js"></script>
    <script src="../assets/js/select2.min.js"></script>

    <script src="../assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <script src="../assets/js/bootstrap-datetimepicker.min.js"></script>
    <script src="../../../ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

    <script src="../assets/js/script.js"></script>
    <script>
      $(function () {
        $("#datetimepicker3").datetimepicker({
          format: "LT",
        });
      });
      $(document).ready(function () {
        $(".gallery").magnificPopup({
          delegate: "a",
          type: "image",
          tLoading: "Loading image #%curr%...",
          mainClass: "mfp-img-mobile",
          gallery: {
            enabled: true,
            navigateByImgClick: true,
            preload: [0, 1], // Will preload 0 - before current, and 1 after the current image
          },
          image: {
            tError:
              '<a href="%url%">The image #%curr%</a> could not be loaded.',
          },
        });
      });
    </script>
</body>
</html>