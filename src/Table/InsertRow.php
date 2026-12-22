<?php
namespace PbClasses\Table;

use PbClasses\Conf;

/**
 * Inserts a row into a table.
 *
 * @author Peter Bieling
 */
class InsertRow {
    protected $table;
    protected $db;

    
    
    public function __construct($db, $table) {
        $this->table = $table;
        $this->db = $db;
    }
    
    
    

    /**
     * 
     * @param array $inArr
     * @return mixed affected rows
     */
    
    public function insert($inArr) {
        //INSERT IGNORE!
        return $this->db->insert($this->table, $inArr, '', true); 
    }
}
