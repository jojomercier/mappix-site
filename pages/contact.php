<h2>Contact</h2>

<form method="post">
    <label>Nom</label>
    <input name="nom" required>
    <label>Message</label>
    <textarea name="message" required></textarea>
    <button type="submit">Envoyer</button>
</form>

<p>Micon vous surveille, ne mentez pas sur votre nom.</p>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "<p>Merci " . htmlspecialchars($_POST["nom"]) . " pour ton message !</p>";
}
?>