<?php

    /*
            what i had like informations
        1) strtotime : compare to element like date (from string to date)

    */ 

    //creating the class

    class Product {
        
        public $ProdName;
        public $expiredDate;
        public $originalPrice;

        public function __construct($ProdName, $expiredDate, $originalPrice){
            $this->ProdName = $ProdName;
            $this->expiredDate = $expiredDate;
            $this->originalPrice = $originalPrice;
        }

        // printing hello message
        public function sayHello(){
            echo "j'ai acheté" . ' ' . $this->ProdName;
        }

        // def Date
        public function DateStayCount(){
            $defDate = ( strtotime($this->expiredDate) - strtotime(date('y-m-d')) ) / 86400 ;
            return $defDate;
        }
        
        // checking if the product is expired or not
        public function CheckExpired(){
            
            if (strtotime($this->expiredDate) > strtotime(date('y-m-d'))){
                echo "le produit est en bon etat :)";
            }

            elseif (strtotime($this->expiredDate) == strtotime(date('y-m-d'))){
                echo "consommez le avant dépasser 24 heure :|";
            }

            else {
                echo "ne consommez pas ce produit :( !";
            }
        }

        /*
        ----- the goal of this function is dynamic sold -----
                1) new what is the product will be expired by counting how much days to stay before be expired 
                2) if the product is expired => end the programm
                3) else check how much days stay for the definition of the sold
        */
        public function getCurrentPrice(){
            $promoPrice = 0;
            $dateLefts = ( strtotime($this->expiredDate) - strtotime(date('y-m-d')) ) / 86400;
            $defDate =  floor($dateLefts); // ex: 19.234 to 19 ==> /N

            // if the product is expired
            if ($defDate < 0 ){
                return "le produit déja périmé";
            }

            // if the product is'nt expired
            // the defDate must to be positif
            else {
                if ($defDate <= 1){
                    $promoPrice = $this->originalPrice * 0.50;
                    return "promo de 50% le prix est :" . " " . $promoPrice . "DH";
                }
                elseif ($defDate <= 4){
                    $promoPrice = $this->originalPrice * 0.30;
                    return "promo de 30% le prix est :" . " " . $promoPrice . "DH";
                }
                else{
                    $promoPrice = $this->originalPrice;
                    return "le prix reste original" . " " . $promoPrice . "DH";
                }
            }           
        }

    }

// testing the class

    $pn1 = new Product('lait', '25-12-03', 4);
    $pn2 = new Product('cookies', '29-05-09', 20);
    $pn3 = new Product('boisson', '26-11-30', 13);
    $pn4 = new Product('boisson', '26-12-02', 13);

    // $pn1->sayHello();
    // $pn2->sayHello();
    // $pn3->sayHello();

    // $pn1->CheckExpired();
    // $pn2->CheckExpired();
    // $pn3->CheckExpired();

    // echo $pn1->getCurrentPrice();
    // echo $pn2->getCurrentPrice();
    // echo $pn3->getCurrentPrice();
    // echo $pn4->getCurrentPrice();
?>