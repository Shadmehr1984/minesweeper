<?php

namespace phpTraining\minesweeper;

use phpTraining\minesweeper\Block;
use phpTraining\minesweeper\Game_status;

class Minesweeper
{
    private array $table;
    private int $blocks_number;

    public function __construct()
    {
        $temp = [];
        for ($i = 0; $i < 16; $i++) {
            for ($j = 0; $j < 16; $j++) {
                $temp[] = new Block(true, 0);
            }
            $this->table[] = $temp;
            unset($temp);
        }

        $x = null;
        $y = null;

        for ($i = 0; $i < 16; $i++) {
            $x = rand(0, 15);
            $y = rand(0, 15);
            if ($this->table[$x][$y]->data == "B") {
                $i--;
                continue;
            }
            $this->table[$x][$y]->data = "B";
            $this->make_content($x, $y);
        }

        $this->blocks_number = 16 * 15;
    }

    private function print_line()
    {
        for ($i = 0; $i < 30; $i++) {
            echo "- ";
        }
        echo "\n";
    }

    private function print_table()
    {
        $this->print_line();
        echo "       ";
        for ($i = 0; $i < 16; $i++) {
            if ($i < 10) {
                echo "{$i}  ";
            } else {
                echo "{$i} ";
            }
        }
        echo "\n\n";
        for ($i = 0; $i < 16; $i++) {
            if ($i < 10) {
                echo "row:{$i}  ";
            } else {
                echo "row:{$i} ";
            }
            for ($j = 0; $j < 16; $j++) {
                if ($this->table[$i][$j]->hide) {
                    echo "H  ";
                } else {
                    echo $this->table[$i][$j]->data . "  ";
                }
            }
            echo "\n";
        }
        $this->print_line();
    }

    private function make_content(int $x, int $y)
    {
        if (isset($this->table[$x][$y + 1]) && $this->table[$x][$y + 1]->data != "B") $this->table[$x][$y + 1]->data++;
        if (isset($this->table[$x][$y - 1]) && $this->table[$x][$y - 1]->data != "B") $this->table[$x][$y - 1]->data++;
        if (isset($this->table[$x + 1][$y]) && $this->table[$x + 1][$y]->data != "B") $this->table[$x + 1][$y]->data++;
        if (isset($this->table[$x - 1][$y]) && $this->table[$x - 1][$y]->data != "B") $this->table[$x - 1][$y]->data++;
        if (isset($this->table[$x + 1][$y + 1]) && $this->table[$x + 1][$y + 1]->data != "B") $this->table[$x + 1][$y + 1]->data++;
        if (isset($this->table[$x + 1][$y - 1]) && $this->table[$x + 1][$y - 1]->data != "B") $this->table[$x + 1][$y - 1]->data++;
        if (isset($this->table[$x - 1][$y + 1]) && $this->table[$x - 1][$y + 1]->data != "B") $this->table[$x - 1][$y + 1]->data++;
        if (isset($this->table[$x - 1][$y - 1]) && $this->table[$x - 1][$y - 1]->data != "B") $this->table[$x - 1][$y - 1]->data++;
    }

    private function select_block(int $x, int $y, bool $first_select): game_status
    {
        if (($x < 0 || $x > 15) || ($y < 0 || $y > 15)) {
            return null;
        }
        if ($this->table[$x][$y]->data == "B" && $first_select) {
            $this->table[$x][$y]->hide == false;
            return game_status::lose;
        }

        $this->table[$x][$y]->hide = false;
        $this->blocks_number--;
        if ($this->blocks_number == 0) {
            return game_status::win;
        }

        if ($this->table[$x][$y]->data == 0) {
            if (isset($this->table[$x + 1][$y]) && $this->table[$x + 1][$y]->hide) $this->select_block($x + 1, $y, false);
            if (isset($this->table[$x - 1][$y]) && $this->table[$x - 1][$y]->hide) $this->select_block($x - 1, $y, false);
            if (isset($this->table[$x][$y + 1]) && $this->table[$x][$y + 1]->hide) $this->select_block($x, $y + 1, false);
            if (isset($this->table[$x][$y - 1]) && $this->table[$x][$y - 1]->hide) $this->select_block($x, $y - 1, false);
        }

        return game_status::continue;
    }

    private function clean_table()
    {
        for ($i = 0; $i < 16; $i++) {
            for ($j = 0; $j < 16; $j++) {
                $this->table[$i][$j]->hide = false;
            }
        }
    }

    public function start_game(){
        $this->print_table($this->table);

        while (true) {
            $x = (int)readline("enter row: ");
            $y = (int)readline("enter column: ");
            $game_status = $this->select_block($x, $y, true);
            if ($game_status == null) {
            echo "\nenter valid row and column\n";
            } else if ($game_status == game_status::lose) {
            echo "you lose\n";
            $this->clean_table($this->table);
            $this->print_table($this->table);
            break;
            } else if ($game_status == game_status::win) {
            echo "you win\n";
            $this->clean_table($this->table);
            $this->print_table($this->table);
            break;
            }
        echo "\n\n";
        $this->print_table($this->table);
        }
    }
}

?>