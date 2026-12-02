<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuestPro</title>
    <?php include 'client/comman.php' ?>
</head>

<body>
    <?php
    session_start();
    include 'client/header.php';

    if (isset($_GET['signup']) && !isset($_SESSION['user']['username'])) {

        include 'client/signup.php';
    } else if ((isset($_GET['login']) && !isset($_SESSION['user']['username']))) {

        include 'client/login.php';
    } else if (isset($_GET['ask'])) {
        include 'client/askquestion.php';
    } else if (isset($_GET['id'])) {
        $question_id = $_GET['id'];
        include 'client/question_details.php';
    } else if (isset($_GET['myquestion'])) {
        $myquestion = $_GET['myquestion'];
        include './client/questions.php';
    } else if (isset($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        include './client/questions.php';
    } else if (isset($_GET['latest'])) {
        include './client/questions.php';
    } else if (isset($_GET['search'])) {
        $serach = $_GET['search'];
        include './client/questions.php';
    } else {
        include './client/questions.php';
    }

    ?>

</body>

</html>