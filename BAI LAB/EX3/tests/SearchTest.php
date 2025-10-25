<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/Models/Product.php';

class SearchTest extends TestCase
{
    private $pdo;
    private $product;

    protected function setUp(): void
    {
        $this->pdo = new PDO('mysql:host=localhost;dbname=test', 'root', 'root');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec("TRUNCATE TABLE products");
        $this->pdo->exec("INSERT INTO products (name) VALUES ('Apple iPhone'), ('Samsung Galaxy'), ('Sony Headphones')");
        $this->product = new Product($this->pdo);
    }

    public function testSearchFound()
    {
        $results = $this->product->search('Apple');
        $this->assertCount(1, $results);
        $this->assertEquals('Apple iPhone', $results[0]['name']);
    }

    public function testSearchNotFound()
    {
        $results = $this->product->search('Nokia');
        $this->assertEmpty($results);
    }
}
