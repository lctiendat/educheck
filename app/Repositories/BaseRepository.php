<?php

namespace App\Repositories;

abstract class BaseRepository implements RepositoryInteface
{
    protected $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function all($columns = ['*'])
    {
        return $this->model::all($columns);
    }

    public function find($id, $columns = ['*'])
    {
        return $this->model::find($id, $columns);
    }

    public function create(array $data)
    {
        return $this->model::create($data);
    }
    public function update(array $data, $id)
    {
        $model = $this->find($id);
        if ($model) {
            $model->update($data);
            return $model;
        }
        return null;
    }
    public function delete($id)
    {
        $model = $this->find($id);
        if ($model) {
            return $model->delete();
        }
        return false;
    }
    public function findBy($field, $value, $columns = ['*'])
    {
        return $this->model::where($field, $value)->first($columns);
    }
}
