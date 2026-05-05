
<?php
trait xabar1 {
  public function msg1() {
    echo "salom ";
  }
  public function msg2() {
    echo "salom ustoz ";
  }
  public function msg3() {
    echo "salom";
  }
}

class xabar {
  use message1;
}

class xabar2 {
  use message1;
}

$obj = new xabar();
$obj->msg1();
echo "";
