<?php

namespace MarkRady\OneARTFoundation\Http;
use Illuminate\Http\Resources\Json\ResourceCollection as Collection;


/**
 * Base controller.
 */
class ResourceCollection extends Collection
{
    public $data_holder =  'data';
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [];
        $data[$this->data_holder] = $this->collection;
        if ($this->isPaginated)
            $data['pagination'] = $this->pagination();
        
        return $data;
    }

    public function pagination()
    {
        return [
            'total' => $this->total(),
            'count' => $this->count(),
            'per_page' => $this->perPage(),
            'current_page' => $this->currentPage(),
            'total_pages' => $this->lastPage()
        ];
    }
}
