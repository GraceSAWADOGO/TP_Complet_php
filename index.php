<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon_Projet_Web_Complet</title>
    <link rel="stylesheet" href="C:\wamp64\www\Bootstrap\bootstrap-5.3.8-dist\css\bootstrap.min.css">
    <script src="C:\wamp64\www\Bootstrap\bootstrap-5.3.8-dist\js\bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="text-center">Liste des Etudiants</h1>
        <br>
        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">
                <i class="bi bi-search"></i> 
            </span>
            <input id="search" type="text" class="form-control" placeholder="Rechercher un etudiant..." aria-label="Search">
        </div>
        <br>

        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">Open modal</button>
            <div class="modal" id="myModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">submit form</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form action="/action_page.php">
                                <div class="mb-3 mt-3">
                                    <label for="firstname" class="form-label">first name</label>
                                    <input type="text" class="form-control" id="firstname" placeholder="Enter your name:" name="firstname">
                                </div>
                                <div class="mb-3 mt-3">
                                    <label for="lastname" class="form-label">last name:</label>
                                    <input type="text" class="form-control" id="lastname" placeholder="Enter your surname:" name="lastname">
                                </div>
                                <div class="mb-3 mt-3">
                                    <br>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input id="search" type="text" class="form-control" placeholder="Rechercher un etudiant..." aria-label="Search">
                                    </div>

                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">Ajouter un étudiant</button>
                                    </div>

                                    <!-- Modal -->
                                    <div class="modal" id="myModal">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Ajouter un étudiant</h4>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="insert.php" method="post">
                                                        <div class="mb-3 mt-3">
                                                            <label for="firstname" class="form-label">First name</label>
                                                            <input type="text" class="form-control" id="firstname" placeholder="Enter your name" name="firstname">
                                                        </div>
                                                        <div class="mb-3 mt-3">
                                                            <label for="lastname" class="form-label">Last name</label>
                                                            <input type="text" class="form-control" id="lastname" placeholder="Enter your surname" name="lastname">
                                                        </div>
                                                        <div class="mb-3 mt-3">
                                                            <label for="age" class="form-label">Age</label>
                                                            <input type="text" class="form-control" id="age" placeholder="Enter your age" name="age">
                                                        </div>
                                                        <div class="mb-3 mt-3">
                                                            <label for="niveau" class="form-label">Niveau</label>
                                                            <select class="form-select" id="niveau" name="niveau">
                                                                <option value="">Choisir le niveau</option>
                                                                <option value="L1">L1</option>
                                                                <option value="L2">L2</option>
                                                                <option value="L3">L3</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                                            <label class="form-check-label" for="remember">Remember me</label>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <br>
                                    <div class="card shadow">
                                        <div class="card-body">
                                            <table class="table table-bordered table-hover">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>First Name</th>
                                                        <th>Last Name</th>
                                                        <th>Classe</th>
                                                        <th>Age</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tableData"></tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>

                                <script>
                                    function chargerEtudiants(query = ""){
                                        $.ajax({
                                            url: "fetch.php",
                                            method: "POST",
                                            data: { search: query },
                                            success: function(data){
                                                $('#tableData').html(data);
                                            }
                                        });
                                    }

                                    $(document).ready(function(){
                                        chargerEtudiants();

                                        $('#search').on('keyup', function(){
                                            chargerEtudiants($(this).val());
                                        });

                                        $('#search').on('keypress', function(e){
                                            if(e.which == 13) chargerEtudiants($(this).val());
                                        });
                                    });
                                </script>
                            </body>
                            </html>