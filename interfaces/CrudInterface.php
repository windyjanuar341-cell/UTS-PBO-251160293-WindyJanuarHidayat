<?php

interface CrudInterface
{
    public function create($data);
    public function readAll();
    public function readById($id);
    public function update($id, $dataBaru);
    public function delete($id);
}
