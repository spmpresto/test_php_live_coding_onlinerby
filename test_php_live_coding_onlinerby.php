<?php

class User
{
    public $name, $age;
    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->age = $age;
    }
}


$users = [
    new User('Mike', 25),
    new User('Bob', 19),
    new User('Alex', 30),
    new User('Alexa', 19),
    new User('Ted', 55),
];

# Разделить пользователей на команды по 2 человека, с минимальной разницей в возрастах.
# Если кому-то нет пары - создать команду из 3 человек.

# Divide the users into teams of two with the smallest possible age difference.
# If there is an odd number of users, form one team of three.

usort($users, function ($a, $b) { return $a->age < $b->age ? 0 : 1; });

$teams = array_chunk($users,2);

if(count(end($teams)) == 1){
    $last = array_pop($teams);
    $teams[count($teams) - 1] = array_merge($teams[count($teams) - 1],$last);

}

echo "<pre>"; var_dump($teams);