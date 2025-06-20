<?php
require_once 'view/PublicTemplate.php';

ob_start();
?>

<section id="aboutme">
    <div class="aboutme-text">
        <h1>À propos de moi</h1>
        <p>
            Après plusieurs années en support technique, j’ai choisi de me reconvertir dans le développement web, 
            domaine qui m’attire pour son aspect technique et sa logique.
        </p>
        <p>
            Autodidacte, j’ai commencé à apprendre le code il y a deux ans et je poursuis aujourd’hui ma formation 
            pour approfondir mes compétences.
        </p>
        <p>
            Mon expérience chez Adobe et Lenovo m’a permis d’acquérir une solide capacité d’analyse et de résolution 
            de problèmes, essentielle en programmation. À travers ce portfolio, je souhaite présenter mon évolution 
            et mes projets.
        </p>
        <p>
            À côté du code : Passionnée de musique, jeux vidéo et voyages, j’aime explorer et apprendre en continu.
        </p>
    </div>
    
    <div class="aboutme-photo">
        <img src="assets/photo.jpg" alt="Photo de Suzon Alberty">
    </div>
</section>

<?php
$content = ob_get_clean();
echo (new PublicTemplate())->render($content, "Suzon Alberty | Présentation");
