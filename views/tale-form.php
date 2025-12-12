<?php
session_start();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Tale Begins - _StoryTeller_v2.0</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>


<body>

    <div class="tale-form">

        <?php include '../includes/header.php'; ?>

        <h2>CREATE NEW TALE</h2>

        <form id="taleForm" action=".../php/begin_tale.php" method="POST">
            <!-- TITLE -->
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
          

            <!-- STEPS -->
            <label for="steps">Steps</label>
            <select id="steps" name="steps" required>
                <option value="5"> 5</option>
                <option value="5"> 6</option>
                <option value="5"> 7</option>
                <option value="5"> 8</option>
                <option value="5"> 9</option>
                <option value="5">10</option>
                <option value="5">11</option>
                <option value="5">12</option>
                <option value="5">13</option>
                <option value="5">14</option>
                <option value="5">15</option>
            </select>

            <!-- THEME -->
            <label for="theme">Theme</label>
            <select id="theme" name="theme" required>
                <option value="free">     Free theme      </option>
                <option value="horror">   Horror          </option>
                <option value="romance">  Romance         </option>
                <option value="fantasy">  Fantasy         </option>
                <option value="adventure">Adventure       </option>
                <option value="mystery">  Thriller/Mistery</option>
                <option value="scifi">    Sci-fi          </option>
            </select>

            <!-- KEYWORD -->
            <label for="keyword">Keyword (optional)</label>
            <input type="text" id="keyword" name="keyword">            

            <!-- FRAGMENT -->
            <label    for="fragment">The Tale                   </label>
            <textarea id="fragment" name="fragment" required></textarea>
            <p        id="wordCounter" class="word-counter">Words: 0</p>
            
            <button type="submit" id="btnPublish">  Publish</button>
            <button type="button" id="cancelPublish">Cancel</button>
            
            <input type="hidden" name="mode" value="new">
        </form>
    </div>


    <!-- SUCCESS MODAL -->
    <div id="successModal" class="success-modal" style="display: none;" >
        <div class="logout-modal-content">
            <p>Fragment has been added successfully </p>
            <p>GO TO:                               </p>
            <div class="logout-modal-buttons">
                <button id="homeBtn">   Home   </button>
                <button id="profileBtn">Profile</button>
            </div>
        </div>
    </div>


    <div id="publishAuthModal" class="publish-auto-modal" style="display: none;">
        <div class="publish-auth-content">
            <p>You must be loged in to publish the content.</p>
            
            <button id="modalLoginBtn">   Login   </button>
            <button id="modalRegisterBtn">Register</button>
            <button id="modalCancelBtn">  Cancel  </button>
        </div>

    </div>
    <script type="module">

        import { initFragmentValidator  } from "../js/modules/fragmentValidator.js";       
        import { restoreTaleDraft       } from "../js/taleStorage.js"              ;        
        import { initTaleFormValidation } from "../js/taleFormValidation.js"       ;
        import { initSubmitFragment     } from "../js/modules/submitFragment.js"   ;
        import { initSuccessRedButtons  } from "../js/modules/successRedModal.js"  ;

        initFragmentValidator("#fragment", "#wordCounter", "#btnPublish");
        restoreTaleDraft      ();
        initTaleFormValidation();
        initSubmitFragment    ();
        initSuccessRedButtons ();

    </script>




</body>

</html>