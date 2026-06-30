<?php 

namespace phpTraining\minesweeper;

class Block{
    public bool $hide;
    public int|string $data;

    public function __construct(bool $hide, int|string $data)
    {
        $this->hide = $hide;
        $this->data = $data;
    }
}

?>