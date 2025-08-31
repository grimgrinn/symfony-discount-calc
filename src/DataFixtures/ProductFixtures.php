<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // moc products
        $product1 = new Product();
        $product1->setName('Samsung OLED TV');
        $product1->setPrice(20000);
        $product1->setCategory('electronics');
        $manager->persist($product1);

        $product2 = new Product();
        $product2->setName('Книга "Война и Мир"');
        $product2->setPrice(500);
        $product2->setCategory('books');
        $manager->persist($product2);

        $product3 = new Product();
        $product3->setName('Xiaomi Smartphone');
        $product3->setPrice(15000);
        $product3->setCategory('electronics');
        $manager->persist($product3);

        // save all products to db
        $manager->flush();
    }
}
