<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $people = [
            [
                "name" => "Robert",
                "email" => "robertbest@mail.ru",
                "prglang" => "C++",
            ],

            [
                "name" => "Maxim",
                "email" => "sigma2t@roblox.com",
                "prglang" => "Java",
            ],

            [
                "name" => "Uljan",
                "email" => "byob@gmail.com",
                "prglang" => "Python",
            ]
        ];
    ?>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Programming language</th>
        </tr>
        <tr>
            <?php   
                foreach ($people as $i){
                    echo "<td>",$i["name"],"</td>";
                }
            ?>
        </tr>
        <tr>
            <?php   
                foreach ($people as $i){
                    echo "<td>",$i["email"],"</td>";
                }
            ?>
        </tr>
        <tr>
            <?php   
                foreach ($people as $i){
                    echo "<td>",$i["prglang"],"</td>";
                }
            ?>
        </tr>
    </table>
</body>
</html>