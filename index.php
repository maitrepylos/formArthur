<?php
require_once 'simple_auth.php';
require_once 'crud_categorie.php';

// Vérifier le statut d'authentification
$pdo = getDatabaseConnection();
$auth = new SimpleAuth($pdo);
$isLoggedIn = $auth->isLoggedIn();

// On récupère le tableau des catégories.
$categories = readCategories();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/htmx/1.9.10/htmx.min.js"></script>
    <link rel="stylesheet" href="style.css">

    <!-- Styles pour le menu admin -->
    <?php if ($isLoggedIn): ?>
        <style>
            .admin-toggle {
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                padding: 12px 16px;
                border-radius: 50px;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                z-index: 1001;
                font-size: 18px;
                transition: all 0.3s ease;
                width: 50px;
                height: 50px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .admin-toggle:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            }

            .admin-menu {
                position: fixed;
                top: 0;
                right: 0;
                width: 280px;
                height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                box-shadow: -2px 0 15px rgba(0,0,0,0.2);
                z-index: 1000;
                color: white;
                overflow-y: auto;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            }

            .admin-menu.show {
                transform: translateX(0);
            }

            .admin-header {
                padding: 25px 20px;
                background: rgba(0,0,0,0.15);
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }

            .admin-logo {
                font-size: 20px;
                font-weight: bold;
                margin-bottom: 12px;
            }

            .admin-user {
                font-size: 14px;
                opacity: 0.9;
                padding: 8px 12px;
                background: rgba(255,255,255,0.1);
                border-radius: 20px;
                margin-top: 10px;
            }

            .admin-nav {
                padding: 20px 0;
            }

            .nav-item {
                display: flex;
                align-items: center;
                padding: 15px 20px;
                color: white;
                text-decoration: none;
                transition: all 0.3s ease;
                font-size: 15px;
            }

            .nav-item:hover {
                background: rgba(255,255,255,0.15);
                padding-left: 30px;
            }

            .nav-item.nav-logout:hover {
                background: rgba(220, 53, 69, 0.3);
            }

            .nav-icon {
                margin-right: 15px;
                font-size: 18px;
                width: 24px;
                text-align: center;
            }

            .nav-divider {
                height: 1px;
                background: rgba(255,255,255,0.2);
                margin: 15px 20px;
            }

            @media (max-width: 768px) {
                .admin-menu {
                    width: 100%;
                    max-width: 320px;
                }
            }
        </style>
    <?php endif; ?>
</head>
<body>

<!-- Menu admin si connecté -->
<?php if ($isLoggedIn): ?>
    <button id="admin-toggle" class="admin-toggle">⚙️</button>

    <div id="admin-menu" class="admin-menu">
        <div class="admin-header">
            <div class="admin-logo">
                <span>⚙️ Admin Panel</span>
            </div>
            <div class="admin-user">
                Bonjour, <strong><?= htmlspecialchars($auth->getCurrentUser()['username']) ?></strong>
            </div>
        </div>


        <button>  <a href="index.php?methode=delete&id=<?php echo $categorie['id'] ?>"</button>



        <nav class="admin-nav">
            <a href="admin_category.php" class="nav-item" target="_blank">
                <span class="nav-icon">📁</span>
                Gestion Catégories
            </a>

            <a href="dossart.php" class="nav-item" target="_blank">
                <span class="nav-icon">🏃</span>
                Mise à jour Dossards
            </a>

            <a href="insertExcel.php" class="nav-item" target="_blank">
                <span class="nav-icon">📊</span>
                Gestion Données
            </a>

        <!--    <a href="exportExcel.php" class="nav-item" target="_blank">
                <span class="nav-icon">⬇️</span>
                Export Excel
            </a>-->

            <div class="nav-divider"></div>

            <a href="index.php" class="nav-item nav-home">
                <span class="nav-icon">🏠</span>
                Retour Formulaire
            </a>

            <a href="logout.php" class="nav-item nav-logout">
                <span class="nav-icon">🚪</span>
                Déconnexion
            </a>
        </nav>
    </div>
<?php endif; ?>

<div class="container">
    <header class="header">
        <div class="logo">
            <img src="logo.png" alt="Artiming">
        </div>
    </header>

    <div id="messages"></div>

    <div class="form-section">
        <form
                hx-post="./process_form.php"
                hx-target="#messages"
                hx-swap="innerHTML"
                hx-on::after-request="if(event.detail.successful && !event.detail.xhr.responseText.includes('❌')) this.reset();">

            <div class="form-grid">

                <div class="form-group">
                    <label for="nom">Nom <span class="required">*</span></label>
                    <input type="text" id="nom" name="nom" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom">
                </div>

                <div class="form-group">
                    <label>Genre</label>
                    <div class="gender-group">
                        <div class="gender-option">
                            <input type="radio" id="homme" name="genre" value="M" checked>
                            <label for="homme">Homme</label>
                        </div>
                        <div class="gender-option">
                            <input type="radio" id="femme" name="genre" value="F">
                            <label for="femme">Femme</label>
                        </div>
                        <div class="gender-option">
                            <input type="radio" id="mixte" name="genre" value="X">
                            <label for="mixte">Autres</label>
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

            </div>

    <div class="form-actions">
        <button type="reset" class="btn btn-secondary">Réinitialiser</button>
        <button type="submit" class="btn btn-primary">OK</button>
    </div>
    </form>
</div>
</div>

<?php if ($isLoggedIn): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const adminToggle = document.getElementById('admin-toggle');
            const adminMenu = document.getElementById('admin-menu');

            if (adminToggle && adminMenu) {
                adminToggle.addEventListener('click', function() {
                    const isOpen = adminMenu.classList.contains('show');

                    if (isOpen) {
                        adminMenu.classList.remove('show');
                        this.innerHTML = '⚙️';
                    } else {
                        adminMenu.classList.add('show');
                        this.innerHTML = '✕';
                    }
                });

                // Fermer le menu en cliquant en dehors
                document.addEventListener('click', function(e) {
                    if (adminMenu.classList.contains('show') &&
                        !adminToggle.contains(e.target) &&
                        !adminMenu.contains(e.target)) {
                        adminMenu.classList.remove('show');
                        adminToggle.innerHTML = '⚙️';
                    }
                });
            }
        });
    </script>
<?php endif; ?>
<!-- Lien discret vers login -->
<div style="position: fixed; bottom: 5px; left: 5px; opacity: 0.3; font-size: 10px;">
    <a href="login.php" style="color: #ccc; text-decoration: none;">LOGIN</a>
</div>

</body>
</html>
