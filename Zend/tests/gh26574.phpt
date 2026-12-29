--TEST--
GH-26574: Use-after-free when __toString() of a property name releases the object
--FILE--
<?php
class PropName {
    public function __toString(): string {
        global $o;
        $o = null;
        return 'prop';
    }
}

function fresh(): void {
    global $o;
    $o = new stdClass;
    $o->prop = 'value';
}

$name = new PropName;

fresh(); var_dump($o->{$name});
fresh(); var_dump($o->{$name} ?? 'default');
fresh(); var_dump(isset($o->{$name}));
fresh(); var_dump(empty($o->{$name}));
fresh(); unset($o->{$name});
fresh(); $o->{$name} = 'new'; var_dump($o);
fresh(); $o->{$name} .= 'x';
fresh(); $o->{$name}++;
fresh(); ++$o->{$name};
fresh(); $r = &$o->{$name}; var_dump($r);
$x = 1;
fresh(); $o->{$name} = &$x;
fresh(); $o->prop = []; $o->{$name}[] = 1;

// The object stays alive if something else still holds it.
fresh(); $keep = $o; var_dump($o->{$name}, $keep->prop);
echo "Done\n";
?>
--EXPECT--
string(5) "value"
string(5) "value"
bool(true)
bool(false)
NULL
NULL
string(5) "value"
string(5) "value"
Done
