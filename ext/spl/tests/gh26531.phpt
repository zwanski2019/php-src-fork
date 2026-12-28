--TEST--
GH-26531 (NULL dereference in AppendIterator::rewind() after appending a non-Iterator through getArrayIterator())
--FILE--
<?php
$it = new AppendIterator();
$it->getArrayIterator()->append(new stdClass);
try {
    foreach ($it as $v) {}
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}

$it = new AppendIterator();
$it->getArrayIterator()->append(42);
try {
    $it->rewind();
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}

$it = new AppendIterator();
$it->append(new ArrayIterator([1]));
$it->getArrayIterator()->append(new stdClass);
try {
    foreach ($it as $v) {
        var_dump($v);
    }
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}

$it = new AppendIterator();
$it->getArrayIterator()->append(new stdClass);
try {
    $it->append(new ArrayIterator([1]));
    foreach ($it as $v) {}
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}
?>
--EXPECT--
AppendIterator can only iterate over Iterator objects, stdClass given
AppendIterator can only iterate over Iterator objects, int given
int(1)
AppendIterator can only iterate over Iterator objects, stdClass given
AppendIterator can only iterate over Iterator objects, stdClass given
