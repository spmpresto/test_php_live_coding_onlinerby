Live coding in onliner.by:
=============

```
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
```

[English]
# Divide the users into teams of two with the smallest possible age difference.
# If there is an odd number of users, form one team of three.

[Russian]
# Разделить пользователей на команды по 2 человека, с минимальной разницей в возрастах.
# Если кому-то нет пары - создать команду из 3 человек.

