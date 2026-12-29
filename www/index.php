<!-- put in ./www directory -->

<html>
 <head>
  <title>Hello...</title>

  <meta charset="utf-8">

  <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

</head>
<body>
    <div class="container">
        <h1>Hi! I'm happy</h1>


    <?php
    $conn = mysqli_connect('db', 'user', 'test', 'myDb');

    if (mysqli_connect_errno()) {
      echo "Failed to connect to MySQL: " . mysqli_connect_error();
      exit();
    }

    $query = "SELECT * From Person";
    $result = mysqli_query($conn, $query);

    echo '<table class="table table-striped">';
    echo '<thead><tr><th></th><th>id</th><th>name</th></tr></thead>';
    while($value = $result->fetch_assoc())
    {
        echo '<tr>';
        echo '<td><a href="#"><span class="glyphicon glyphicon-search"></span></a></td>';
        foreach($value as $element){
            echo '<td>' . $element . '</td>';
        }

        echo '</tr>';
    }
    echo '</table>';

    $result->close();

    mysqli_close($conn);

    ?>
    <h2>Данные из PostgreSQL</h2>
    <?php
    try {
        $pg = new PDO(
            'pgsql:host=postgres;port=5432;dbname=labdb',
            'pguser',
            'pgpass',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $rows = $pg->query('SELECT id, name FROM person ORDER BY id');
        echo '<table class="table table-striped">';
        echo '<thead><tr><th>ID</th><th>Имя</th></tr></thead>';
        foreach ($rows as $row) {
            echo '<tr><td>' . htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8')
                . '</td><td>' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8')
                . '</td></tr>';
        }
        echo '</table>';
    } catch (PDOException $e) {
        error_log('PostgreSQL: ' . $e->getMessage());
        echo '<p>Не удалось получить данные из PostgreSQL; проверьте логи www.</p>';
    }
    ?>
    </div>
</body>
</html>
