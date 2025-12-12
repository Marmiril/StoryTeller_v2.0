<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Tale</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

    <h2>Create New Tale</h2>

    <form id="taleForm" method="POST">

        <label for="title">Title</label>
        <input type="text" id="title" name="title">

        <label for="steps">Steps</label>
        <select id="steps" name="steps">
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
        </select>

        <label for="theme">Theme</label>
        <select id="theme" name="theme">
            <option value="free">Free</option>
            <option value="horror">Horror</option>
        </select>

        <label for="keyword">Keyword</label>
        <input type="text" id="keyword" name="keyword">

        <label for="fragment">Fragment</label>
        <textarea id="fragment" name="fragment"></textarea>

        <input type="hidden" name="mode" value="new">

        <button type="submit">Publish</button>

    </form>


    <!-- SUCCESS MODAL -->
    <div id="successModal" style="display:none; background:#0008; position:fixed; inset:0; color:white; text-align:center; padding-top:100px;">
        <h3>Fragment added</h3>
    </div>


    <script type="module">
        import {
            initSubmitFragment
        } from "../js/modules/submitFragment2.js";
        import {
            initSuccessRedButtons
        } from "../js/modules/successRedModal2.js";

        initSubmitFragment();
        initSuccessRedButtons();
    </script>

</body>

</html>