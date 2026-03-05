<?php
class view
{
    private $db;

    public function __construct($conn)
    {
        $this->db = $conn;
    }

    // INVOICE REPORT
    public function getInvoiceReport($start, $end)
    {
        $sql = "SELECT 
                i.invoice_no,
                i.date,
                i.time,
                c.first_name,
                c.middle_name,
                c.last_name,
                i.item_count,
                i.amount
            FROM invoice i
            LEFT JOIN (
                SELECT 
                    id,
                    first_name,
                    middle_name,
                    last_name,
                    ROW_NUMBER() OVER (ORDER BY id) AS index_customer
                FROM customer
            ) c ON i.customer = c.index_customer
            WHERE i.date BETWEEN :start AND :end";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start' => $start,
            'end' => $end
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // INVOICE ITEM REPORT
    public function getInvoiceItemReport($start, $end)
    {
        $sql = "SELECT 
                    im.invoice_no,
                    i.date,
                    i.time,
                    im.quantity,
                    im.unit_price,
                    im.amount
                FROM invoice_master im
                LEFT JOIN invoice i ON i.invoice_no = im.invoice_no
                LEFT JOIN item it ON it.id = CAST(im.item_id AS UNSIGNED)
                WHERE i.date BETWEEN :start AND :end";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'start' => $start,
            'end' => $end
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ITEM REPORT
    public function getItemReport($start, $end)
    {
        $sql = "SELECT 
                    i.item_code,
                    i.item_name,
                    i.quantity,
                    i.unit_price,
                    cat.category AS item_category,
                    sub.sub_category AS item_subcategory
                FROM item i
                LEFT JOIN item_category cat ON i.item_category = cat.id
                LEFT JOIN item_subcategory sub ON i.item_subcategory = sub.id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
