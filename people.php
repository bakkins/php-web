<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        class Person {
            private $name;
            private $email;
            private $programmingLanguages;

            public function __construct($name, $email, $programmingLanguages = []) {
                $this->name = $name;
                $this->email = $email;
                $this->programmingLanguages = $programmingLanguages;

            }

            public function getName() {
                return $this->name;
            }

            public function setName($name) {
                $this->name = $name;
            }

            public function getEmail() {
                return $this->email;
            }

            public function setEmail($email) {
                $this->email = $email;
            }

            public function getProgrammingLanguages() {
                return $this->programmingLanguages;
            }

            public function setProgrammingLanguages($programmingLanguages) {
                $this->programmingLanguages = $programmingLanguages;
            }

            public function addProgrammingLanguage($language) {
                $this->programmingLanguages[] = $language;
            }

            public function displayInfo() {
                echo "Name: " . $this->name . "\n";
                echo "Email: " . $this->email . "\n";
                echo "Programming Languages: " . $this->programmingLanguages . "\n";
            }
        }

        class PeopleDatabase {
            private $person;

            public function __construct($person) {
                $this->person = $person;
            }

             public function getPerson() {
                return $this->person;
            }

            public function setPerson($person) {
                $this->name = $person;
            }

        }

    $person1 = new Person("Robert", "robertsigma@gmail.com", ["C++", "Java"]);
    $person2 = new Person("Maxim", "adwa@gmail.com", ["Java"]);
    $person3 = new Person("Uljan", "awd@mail.ru", ["Assembly"]);


    print_r($people[0]);

    ?>

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Programming language</th>
        </tr>
        
    </table>
</body>
</html>