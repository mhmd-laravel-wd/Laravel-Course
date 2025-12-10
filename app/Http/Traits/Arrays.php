<?php

namespace App\Http\Traits;

trait Arrays
{


    /**
     * Summary of sort_array [status,data]
     * @param mixed $array
     * @param mixed $sort
     * @return array
     */
    public function sort_array(array $array,string $sort): array
    {

        if (!in_array($sort, ['up', 'down'])) {
            return [false,[]];
        }
        if ($sort == 'up') {
            for ($i = 0; $i < count($array); $i++) {
                for ($j = 0; $j < count($array); $j++) {
                    if ($array[$i] < $array[$j]) {
                        $temp = $array[$i];
                        $array[$i] = $array[$j];
                        $array[$j] = $temp;
                    }
                }
            }
        } else {
            for ($i = 0; $i < count($array); $i++) {
                for ($j = 0; $j < count($array); $j++) {
                    if ($array[$i] > $array[$j]) {
                        $temp = $array[$i];
                        $array[$i] = $array[$j];
                        $array[$j] = $temp;
                    }
                }
            }
        }

        return [true,$array];
    }
}
