<?php

namespace Proglab\PrintSmarterApiClient\Dto;

class Product
{
    public string $project_name= "Book Sample";
    public string $product_id_client= "Book Sample";
    public string $product_id= "printsmartergmbh_hardcover";
    public int $pages= 126;
    public string $file_cover= "https://printsmarter.de/book/cover.pdf";
    public string $file_content=  "https://printsmarter.de/book/content.pdf";
    public int $quantity = 1;
}
