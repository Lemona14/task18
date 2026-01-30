<?php


class MagicTask
{
    private $storage = [];

    public function __get($name)
    {
        return $this->storage[$name] ?? "Not Found";
    }

    public function __set($name, $value)
    {
        $this->storage[$name] = $value;
    }

    public function __call($name, $arguments)
    {
        echo "Calling method: $name with " . implode(', ', $arguments);
    }

    public static function __callStatic($name, $arguments)
    {
        echo "Calling static method: $name with " . implode(', ', $arguments);
    }

    public function __clone()
    {
        echo "Object Cloned";
    }

    public function __toString()
    {
        return "MagicTask Object";
    }

    public function __invoke($data)
    {
        echo "Object invoked with: $data";
    }
}

$obj = new MagicTask();

$obj->username = "Ahmed";
echo $obj->username;

$obj->saveData("Param1", "Param2");

MagicTask::sendNotification("Static Alert");

echo $obj;

$obj("Testing Invoke");

$newObj = clone $obj;
