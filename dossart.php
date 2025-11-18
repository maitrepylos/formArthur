<?php
require_once 'auth_check.php';
require_once 'crud_categorie.php';

// On récupère le tableau des catégories.
$categories = readCategories();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour Dossards</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/htmx/1.9.10/htmx.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header class="header">
        <div class="logo">
            <img src="logo.png" alt="Artiming">
        </div>
    </header>

    <div id="messages"></div>

    <div class="form-section">
        <!-- Zone de recherche -->
        <div class="search-container">
            <label for="search_participant">Rechercher un participant :</label>
            <input type="text"
                   id="search_participant"
                   name="search_participant"
                   placeholder="Tapez le nom ou prénom..."
                   hx-get="search_participants.php"
                   hx-target="#search-results"
                   hx-trigger="keyup changed delay:300ms"
                   hx-include="this"
                   autocomplete="off">
            <div id="search-results"></div>
        </div>

        <!-- Info participant sélectionné -->
        <div id="participant-info" class="participant-info">
            <h4>Participant sélectionné :</h4>
            <div id="participant-details"></div>
        </div>

        <form hx-post="update_form.php" hx-target="#messages" hx-swap="innerHTML">
            <input type="hidden" id="participant_id" name="participant_id">

            <div class="form-grid">
                <div>
                    <div class="form-group">
                        <label for="dossard">Dossard <span class="required">*</span></label>
                        <input type="text" id="dossard" name="dossard" style="background: #e74c3c;" required>
                    </div>

                    <div class="form-group">
                        <label for="nom">Nom <span class="required">*</span></label>
                        <input type="text" id="nom" name="nom" required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom <span class="required">*</span></label>
                        <input type="text" id="prenom" name="prenom" required>
                    </div>

                    <div class="form-group">
                        <label>Genre</label>
                        <div class="gender-group">
                            <div class="gender-option">
                                <input type="radio" id="homme" name="genre" value="homme">
                                <label for="homme">Homme</label>
                            </div>
                            <div class="gender-option">
                                <input type="radio" id="femme" name="genre" value="femme">
                                <label for="femme">Femme</label>
                            </div>
                            <div class="gender-option">
                                <input type="radio" id="mixte" name="genre" value="mixte">
                                <label for="mixte">Mixte</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="form-group">
                        <label for="date_naissance">Date naiss.</label>
                        <input type="date" id="date_naissance" name="date_naissance">
                    </div>

                    <div class="form-group">
                        <label for="categorie">Courses</label>
                        <select id="categorie" name="categorie">
                            <option value="">Sélectionner une course</option>
                            <?php foreach ($categories as $value => $label): ?>
                                <option value="<?php echo htmlspecialchars($value); ?>">
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <div class="form-group">
                        <label for="club">Club</label>
                        <input type="text" id="club" name="club">
                    </div>

                    <div class="form-group">
                        <label for="nationalite">Nationalité</label>
                        <select id="nationalite" name="nationalite">
                            <option value="">Sélectionner un pays</option>
                            <option value="AND">🇦🇩 Andorre</option>
                            <option value="ARE">🇦🇪 Émirats arabes unis</option>
                            <option value="AFG">🇦🇫 Afghanistan</option>
                            <option value="ATG">🇦🇬 Antigua-et-Barbuda</option>
                            <option value="AIA">🇦🇮 Anguilla</option>
                            <option value="ALB">🇦🇱 Albanie</option>
                            <option value="ARM">🇦🇲 Arménie</option>
                            <option value="AGO">🇦🇴 Angola</option>
                            <option value="ARG">🇦🇷 Argentine</option>
                            <option value="ASM">🇦🇸 Samoa américaines</option>
                            <option value="AUT">🇦🇹 Autriche</option>
                            <option value="AUS">🇦🇺 Australie</option>
                            <option value="ABW">🇦🇼 Aruba</option>
                            <option value="AZE">🇦🇿 Azerbaïdjan</option>
                            <option value="BIH">🇧🇦 Bosnie-Herzégovine</option>
                            <option value="BRB">🇧🇧 Barbade</option>
                            <option value="BGD">🇧🇩 Bangladesh</option>
                            <option value="BEL" selected>🇧🇪 Belgique</option>
                            <option value="BFA">🇧🇫 Burkina Faso</option>
                            <option value="BGR">🇧🇬 Bulgarie</option>
                            <option value="BHR">🇧🇭 Bahreïn</option>
                            <option value="BDI">🇧🇮 Burundi</option>
                            <option value="BEN">🇧🇯 Bénin</option>
                            <option value="BMU">🇧🇲 Bermudes</option>
                            <option value="BRN">🇧🇳 Brunei</option>
                            <option value="BOL">🇧🇴 Bolivie</option>
                            <option value="BRA">🇧🇷 Brésil</option>
                            <option value="BHS">🇧🇸 Bahamas</option>
                            <option value="BTN">🇧🇹 Bhoutan</option>
                            <option value="BWA">🇧🇼 Botswana</option>
                            <option value="BLR">🇧🇾 Biélorussie</option>
                            <option value="BLZ">🇧🇿 Belize</option>
                            <option value="CAN">🇨🇦 Canada</option>
                            <option value="COD">🇨🇩 République démocratique du Congo</option>
                            <option value="CAF">🇨🇫 République centrafricaine</option>
                            <option value="COG">🇨🇬 République du Congo</option>
                            <option value="CHE">🇨🇭 Suisse</option>
                            <option value="CIV">🇨🇮 Côte d'Ivoire</option>
                            <option value="CHL">🇨🇱 Chili</option>
                            <option value="CMR">🇨🇲 Cameroun</option>
                            <option value="CHN">🇨🇳 Chine</option>
                            <option value="COL">🇨🇴 Colombie</option>
                            <option value="CRI">🇨🇷 Costa Rica</option>
                            <option value="CUB">🇨🇺 Cuba</option>
                            <option value="CPV">🇨🇻 Cap-Vert</option>
                            <option value="CYP">🇨🇾 Chypre</option>
                            <option value="CZE">🇨🇿 République tchèque</option>
                            <option value="DEU">🇩🇪 Allemagne</option>
                            <option value="DJI">🇩🇯 Djibouti</option>
                            <option value="DNK">🇩🇰 Danemark</option>
                            <option value="DMA">🇩🇲 Dominique</option>
                            <option value="DOM">🇩🇴 République dominicaine</option>
                            <option value="DZA">🇩🇿 Algérie</option>
                            <option value="ECU">🇪🇨 Équateur</option>
                            <option value="EST">🇪🇪 Estonie</option>
                            <option value="EGY">🇪🇬 Égypte</option>
                            <option value="ERI">🇪🇷 Érythrée</option>
                            <option value="ESP">🇪🇸 Espagne</option>
                            <option value="ETH">🇪🇹 Éthiopie</option>
                            <option value="FIN">🇫🇮 Finlande</option>
                            <option value="FJI">🇫🇯 Fidji</option>
                            <option value="FSM">🇫🇲 Micronésie</option>
                            <option value="FRA">🇫🇷 France</option>
                            <option value="GAB">🇬🇦 Gabon</option>
                            <option value="GBR">🇬🇧 Royaume-Uni</option>
                            <option value="GRD">🇬🇩 Grenade</option>
                            <option value="GEO">🇬🇪 Géorgie</option>
                            <option value="GHA">🇬🇭 Ghana</option>
                            <option value="GMB">🇬🇲 Gambie</option>
                            <option value="GIN">🇬🇳 Guinée</option>
                            <option value="GNQ">🇬🇶 Guinée équatoriale</option>
                            <option value="GRC">🇬🇷 Grèce</option>
                            <option value="GTM">🇬🇹 Guatemala</option>
                            <option value="GNB">🇬🇼 Guinée-Bissau</option>
                            <option value="GUY">🇬🇾 Guyana</option>
                            <option value="HND">🇭🇳 Honduras</option>
                            <option value="HRV">🇭🇷 Croatie</option>
                            <option value="HTI">🇭🇹 Haïti</option>
                            <option value="HUN">🇭🇺 Hongrie</option>
                            <option value="IDN">🇮🇩 Indonésie</option>
                            <option value="IRL">🇮🇪 Irlande</option>
                            <option value="ISR">🇮🇱 Israël</option>
                            <option value="IND">🇮🇳 Inde</option>
                            <option value="IRQ">🇮🇶 Irak</option>
                            <option value="IRN">🇮🇷 Iran</option>
                            <option value="ISL">🇮🇸 Islande</option>
                            <option value="ITA">🇮🇹 Italie</option>
                            <option value="JAM">🇯🇲 Jamaïque</option>
                            <option value="JOR">🇯🇴 Jordanie</option>
                            <option value="JPN">🇯🇵 Japon</option>
                            <option value="KEN">🇰🇪 Kenya</option>
                            <option value="KGZ">🇰🇬 Kirghizistan</option>
                            <option value="KHM">🇰🇭 Cambodge</option>
                            <option value="KIR">🇰🇮 Kiribati</option>
                            <option value="COM">🇰🇲 Comores</option>
                            <option value="KNA">🇰🇳 Saint-Kitts-et-Nevis</option>
                            <option value="PRK">🇰🇵 Corée du Nord</option>
                            <option value="KOR">🇰🇷 Corée du Sud</option>
                            <option value="KWT">🇰🇼 Koweït</option>
                            <option value="KAZ">🇰🇿 Kazakhstan</option>
                            <option value="LAO">🇱🇦 Laos</option>
                            <option value="LBN">🇱🇧 Liban</option>
                            <option value="LCA">🇱🇨 Sainte-Lucie</option>
                            <option value="LIE">🇱🇮 Liechtenstein</option>
                            <option value="LKA">🇱🇰 Sri Lanka</option>
                            <option value="LBR">🇱🇷 Liberia</option>
                            <option value="LSO">🇱🇸 Lesotho</option>
                            <option value="LTU">🇱🇹 Lituanie</option>
                            <option value="LUX">🇱🇺 Luxembourg</option>
                            <option value="LVA">🇱🇻 Lettonie</option>
                            <option value="LBY">🇱🇾 Libye</option>
                            <option value="MAR">🇲🇦 Maroc</option>
                            <option value="MCO">🇲🇨 Monaco</option>
                            <option value="MDA">🇲🇩 Moldavie</option>
                            <option value="MNE">🇲🇪 Monténégro</option>
                            <option value="MDG">🇲🇬 Madagascar</option>
                            <option value="MHL">🇲🇭 Îles Marshall</option>
                            <option value="MKD">🇲🇰 Macédoine du Nord</option>
                            <option value="MLI">🇲🇱 Mali</option>
                            <option value="MMR">🇲🇲 Myanmar</option>
                            <option value="MNG">🇲🇳 Mongolie</option>
                            <option value="MRT">🇲🇷 Mauritanie</option>
                            <option value="MLT">🇲🇹 Malte</option>
                            <option value="MUS">🇲🇺 Maurice</option>
                            <option value="MDV">🇲🇻 Maldives</option>
                            <option value="MWI">🇲🇼 Malawi</option>
                            <option value="MEX">🇲🇽 Mexique</option>
                            <option value="MYS">🇲🇾 Malaisie</option>
                            <option value="MOZ">🇲🇿 Mozambique</option>
                            <option value="NAM">🇳🇦 Namibie</option>
                            <option value="NER">🇳🇪 Niger</option>
                            <option value="NGA">🇳🇬 Nigeria</option>
                            <option value="NIC">🇳🇮 Nicaragua</option>
                            <option value="NLD">🇳🇱 Pays-Bas</option>
                            <option value="NOR">🇳🇴 Norvège</option>
                            <option value="NPL">🇳🇵 Népal</option>
                            <option value="NRU">🇳🇷 Nauru</option>
                            <option value="NIU">🇳🇺 Niue</option>
                            <option value="NZL">🇳🇿 Nouvelle-Zélande</option>
                            <option value="OMN">🇴🇲 Oman</option>
                            <option value="PAN">🇵🇦 Panama</option>
                            <option value="PER">🇵🇪 Pérou</option>
                            <option value="PNG">🇵🇬 Papouasie-Nouvelle-Guinée</option>
                            <option value="PHL">🇵🇭 Philippines</option>
                            <option value="PAK">🇵🇰 Pakistan</option>
                            <option value="POL">🇵🇱 Pologne</option>
                            <option value="PRT">🇵🇹 Portugal</option>
                            <option value="PLW">🇵🇼 Palaos</option>
                            <option value="PRY">🇵🇾 Paraguay</option>
                            <option value="QAT">🇶🇦 Qatar</option>
                            <option value="ROU">🇷🇴 Roumanie</option>
                            <option value="SRB">🇷🇸 Serbie</option>
                            <option value="RUS">🇷🇺 Russie</option>
                            <option value="RWA">🇷🇼 Rwanda</option>
                            <option value="SAU">🇸🇦 Arabie saoudite</option>
                            <option value="SLB">🇸🇧 Îles Salomon</option>
                            <option value="SYC">🇸🇨 Seychelles</option>
                            <option value="SDN">🇸🇩 Soudan</option>
                            <option value="SWE">🇸🇪 Suède</option>
                            <option value="SGP">🇸🇬 Singapour</option>
                            <option value="SVN">🇸🇮 Slovénie</option>
                            <option value="SVK">🇸🇰 Slovaquie</option>
                            <option value="SLE">🇸🇱 Sierra Leone</option>
                            <option value="SMR">🇸🇲 Saint-Marin</option>
                            <option value="SEN">🇸🇳 Sénégal</option>
                            <option value="SOM">🇸🇴 Somalie</option>
                            <option value="SUR">🇸🇷 Suriname</option>
                            <option value="STP">🇸🇹 Sao Tomé-et-Principe</option>
                            <option value="SLV">🇸🇻 El Salvador</option>
                            <option value="SYR">🇸🇾 Syrie</option>
                            <option value="SWZ">🇸🇿 Eswatini</option>
                            <option value="TCD">🇹🇩 Tchad</option>
                            <option value="TGO">🇹🇬 Togo</option>
                            <option value="THA">🇹🇭 Thaïlande</option>
                            <option value="TJK">🇹🇯 Tadjikistan</option>
                            <option value="TLS">🇹🇱 Timor oriental</option>
                            <option value="TKM">🇹🇲 Turkménistan</option>
                            <option value="TUN">🇹🇳 Tunisie</option>
                            <option value="TON">🇹🇴 Tonga</option>
                            <option value="TUR">🇹🇷 Turquie</option>
                            <option value="TTO">🇹🇹 Trinité-et-Tobago</option>
                            <option value="TUV">🇹🇻 Tuvalu</option>
                            <option value="TWN">🇹🇼 Taïwan</option>
                            <option value="TZA">🇹🇿 Tanzanie</option>
                            <option value="UKR">🇺🇦 Ukraine</option>
                            <option value="UGA">🇺🇬 Ouganda</option>
                            <option value="USA">🇺🇸 États-Unis</option>
                            <option value="URY">🇺🇾 Uruguay</option>
                            <option value="UZB">🇺🇿 Ouzbékistan</option>
                            <option value="VAT">🇻🇦 Vatican</option>
                            <option value="VCT">🇻🇨 Saint-Vincent-et-les-Grenadines</option>
                            <option value="VEN">🇻🇪 Venezuela</option>
                            <option value="VNM">🇻🇳 Vietnam</option>
                            <option value="VUT">🇻🇺 Vanuatu</option>
                            <option value="WSM">🇼🇸 Samoa</option>
                            <option value="YEM">🇾🇪 Yémen</option>
                            <option value="ZAF">🇿🇦 Afrique du Sud</option>
                            <option value="ZMB">🇿🇲 Zambie</option>
                            <option value="ZWE">🇿🇼 Zimbabwe</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="code_uci">Code UCI</label>
                        <input type="text" id="code_uci" name="code_uci">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="acquite">Acquité</label>
                <div class="checkbox-container">
                    <input type="checkbox" id="acquite" name="acquite">
                    <span class="checkbox-label">Paiement reçu</span>
                </div>
            </div>

            <div class="buttons">
                <button type="button" class="btn btn-secondary" onclick="resetForm()">Réinitialiser</button>
                <button type="submit" class="btn btn-primary" id="submit-btn" disabled>Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
    function selectParticipant(element) {
        const data = element.dataset;

        document.getElementById('participant_id').value = data.id;
        document.getElementById('nom').value = data.nom;
        document.getElementById('prenom').value = data.prenom;
        document.getElementById('date_naissance').value = data.date;
        document.getElementById('categorie').value = data.epreuve;
        document.getElementById('club').value = data.club || '';
        document.getElementById('nationalite').value = data.nationalite || '';
        document.getElementById('code_uci').value = data.codeuci || '';

        const acquiteCheckbox = document.getElementById('acquite');
        const checkboxContainer = acquiteCheckbox.closest('.checkbox-container');
        const isAcquite = data.acquite === '1' || data.acquite === 1;

        acquiteCheckbox.checked = isAcquite;

        if (isAcquite) {
            checkboxContainer.classList.remove('not-paid');
            checkboxContainer.classList.add('paid');
        } else {
            checkboxContainer.classList.remove('paid');
            checkboxContainer.classList.add('not-paid');
        }

        const sexeMapping = {'M': 'homme', 'F': 'femme', 'X': 'mixte'};
        const genre = sexeMapping[data.sexe] || 'mixte';
        document.getElementById(genre).checked = true;

        if (data.dossart && data.dossart !== 'null') {
            document.getElementById('dossard').value = data.dossart;
        } else {
            document.getElementById('dossard').value = '';
        }

        const participantInfo = document.getElementById('participant-info');
        const participantDetails = document.getElementById('participant-details');

        participantDetails.innerHTML = `
            <strong>${data.nom} ${data.prenom}</strong><br>
            Épreuve: ${data.epreuve}<br>
            ${data.dossart && data.dossart !== 'null' ? `Dossard actuel: ${data.dossart}` : 'Aucun dossard assigné'}<br>
            <span style="color: ${isAcquite ? '#27ae60' : '#e74c3c'}; font-weight: bold;">
                ${isAcquite ? '✓ Acquité' : '✗ Non acquité'}
            </span>
        `;

        participantInfo.style.display = 'block';
        document.getElementById('search-results').innerHTML = '';
        document.getElementById('search_participant').value = `${data.nom} ${data.prenom}`;
        document.getElementById('submit-btn').disabled = false;
        document.getElementById('dossard').focus();
    }

    function resetForm() {
        document.querySelector('form').reset();
        document.getElementById('messages').innerHTML = '';
        document.getElementById('search-results').innerHTML = '';
        document.getElementById('search_participant').value = '';
        document.getElementById('participant-info').style.display = 'none';
        document.getElementById('submit-btn').disabled = true;

        document.querySelectorAll('input[name="genre"]').forEach(radio => {
            radio.checked = false;
        });

        const checkboxContainer = document.querySelector('.checkbox-container');
        if (checkboxContainer) {
            checkboxContainer.classList.remove('paid', 'not-paid');
        }
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-container')) {
            const results = document.getElementById('search-results');
            if (results && !results.contains(e.target)) {
                results.innerHTML = '';
            }
        }
    });

    document.getElementById('acquite').addEventListener('change', function() {
        const checkboxContainer = this.closest('.checkbox-container');
        if (this.checked) {
            checkboxContainer.classList.remove('not-paid');
            checkboxContainer.classList.add('paid');
        } else {
            checkboxContainer.classList.remove('paid');
            checkboxContainer.classList.add('not-paid');
        }
    });

    document.body.addEventListener('htmx:afterSwap', function(event) {
        if (event.detail.target.id === 'messages') {
            const successMessage = event.detail.target.querySelector('.success-message');

            if (successMessage) {
                setTimeout(function() {
                    window.location.href = "dossart.php";
                }, 4000);
            }
        }
    });
</script>

</body>
</html>