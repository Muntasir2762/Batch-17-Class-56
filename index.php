
<?php

    class Parents {

        public $x =10;

        public function flat()
        {
            echo "2BHK Flat <br>";
        }

        protected function car()
        {
            echo "BMW <br>";
        }

        public function useCar()
        {
            $this->car();
        }

        private function diary()
        {
            echo "This a diary";
        }

        private function readDiary()
        {
            $this->diary();
        }


    }

    class Child extends Parents {
    
        public function useParentFlat()
        {
            $this->flat();
        }

        public function useParentCar()
        {
            $this->car();
        }

        public function readParentDiary()
        {
            $this->readDiary();
        }

        public function bike()
        {
            echo "R15-V3 <br>";
        }
        
    }

    $child = new Child();
    $child->bike();
    $child->useParentCar();
    $child->readParentDiary();

    $parent = new Parents();
    $parent->useCar();
    // $parent->diary();
?>