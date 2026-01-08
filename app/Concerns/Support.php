<?php

namespace App\Concerns;

trait Support
{
    protected $buttons = [];

    public function getStatus()
    {
        if($this->is_active) {
            return "<span class='badge badge-success'>Active</span>";
        }

        return "<span class='badge badge-danger'>Inactive</span>";
    }

    public function customBadge($label, $badge = 'success')
    {
        return "<span class='badge badge-{$badge}'>{$label}</span>";
    }

    public function addDestroyButton(string $routeName)
    {
        $formId = $this->id;
        $this->buttons['diestroy'] = "<a class='btn btn-sm btn-alt-danger ml-2' href='#'
                onclick='event.preventDefault(); confirmDelete(`".$formId."`);'><i class='fa fa-fw fa-times'></i>
            </a>

            <form id='destroy-form-{$this->id}' action='".route($routeName, $this->id)."' method='POST' class='d-none'>
                <input type='hidden' name='_token' value='".csrf_token()."'>
                <input type='hidden' name='_method' value='DELETE'>
            </form>";
    }

    public function addEditModalButton(string $routeName, $modal = false)
    {
        if($modal) {
            $this->buttons['edit'] = '<button
                    type="button"
                    class="btn btn-sm btn-alt-primary ml-2"
                    data-toggle="modal"
                    data-targetid="'.$this->id.'"
                    data-url="'.route($routeName, $this->id).'"
                    onclick="event.preventDefault(); edit(this)"
                    data-target="#edit-modal">
                    <i class="fa fa-fw fa-pen"></i>
                </button>';
        } else {
            $this->buttons['edit'] = '<a
                    href="'. route($routeName, $this->id) .'"
                    class="btn btn-sm btn-alt-info mr-1 ml-2"
                    title="Edit">
                    <i class="fa fa-fw fa-pen"></i>
                    </a>';
        }
    }

    public function addAssignModalButton(string $routeName, $modal = false)
    {
        if($modal) {
            $this->buttons['assign'] = '<button
                    type="button"
                    class="btn btn-sm btn-alt-primary ml-2"
                    data-toggle="modal"
                    data-targetid="'.$this->id.'"
                    data-url="'.route($routeName, $this->id).'"
                    onclick="event.preventDefault(); assign(this)"
                    data-target="#assign-modal">
                    <i class="fa fa-fw fa-plus"></i>
                </button>';
        } else {
            $this->buttons['assign'] = '<a
                    href="'. route($routeName, $this->id) .'"
                    class="btn btn-sm btn-alt-info mr-1"
                    title="assign">
                    <i class="fa fa-fw fa-plus"></i>
                    </a>';
        }
    }


    public function addCustomButton($url, $name = "<i class='fa fa-fw fa-pen'></i>", $title = "")
    {
        $this->buttons[] = '<a
            href="'. $url .'"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            >
            '.$name.'
            </a>';
    }

    public function addApproveButton($url, $name = "<i class='fa fa-fw fa-pen'></i>", $title = "", $modal = false)
    {
        if($modal) {
            $this->buttons[] = '<a
            type="button"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            data-toggle="modal"
            data-targetid="'.$this->id.'"
            data-url="'.$url.'"
            onclick="event.preventDefault(); edit(this)"
            data-target="#edit-modal"
            >
            '.$name.'
            </a>';
        }else{
            $this->buttons[] = '<a
            href="'. $url .'"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            >
            '.$name.'
            </a>';
        }
        
    }

    public function addShowButton($url, $name = "<i class='fa fa-fw eye'></i>", $title = "", $modal = false)
    {
        if($modal) {
            $this->buttons[] = '<a
            type="button"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            data-toggle="modal"
            data-targetid="'.$this->id.'"
            data-url="'.$url.'"
            >
            '.$name.'
            </a>';
        }else{
            $this->buttons[] = '<a
            href="'. $url .'/'.$this->id.'"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            >
            '.$name.'
            </a>';
        }
        
    }


    public function addBackApproveButton($url, $name = "<i class='fa fa-fw fa-pen'></i>", $title = "", $modal = false)
    {
        // if($modal) {
        //     $this->buttons[] = '<a
        //     type="button"
        //     class="btn btn-sm btn-alt-info mr-1"
        //     title="'.$title.'"
        //     data-toggle="modal"
        //     data-targetid="'.$this->id.'"
        //     data-url="'.$url.'"
        //     onclick="event.preventDefault(); edit(this)"
        //     data-target="#edit-modal"
        //     >
        //     '.$name.'
        //     </a>';
        // }else{
            $this->buttons[] = '<a
            href="'. $url .'/'.$this->id.'"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            >
            '.$name.'
            </a>';
        // }
        
    }

    public function addStatusButton($url, $name = "<i class='fa fa-fw fa-pen'></i>", $title = "", $modal = false)
    {
        if($modal) {
            $this->buttons[] = '<a
            type="button"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            data-toggle="modal"
            data-targetid="'.$this->id.'"
            data-url="'. route($url, $this->id) .'"
            onclick="event.preventDefault(); status_edit(this)"
            data-target="#status-modal"
            >
            '.$name.'
            </a>';
        }else{
            $this->buttons[] = '<a
            href="'. route($url, $this->id) .'"
            class="btn btn-sm btn-alt-info mr-1"
            title="'.$title.'"
            >
            '.$name.'
            </a>';
        }
        
    }

    public function getButton(string $name)
    {
        return isset($this->buttons[$name]) ? $this->buttons[$name] : "";
    }
    
    public function getButtons()
    {
        $buttons = "";
        
        foreach($this->buttons as $button) {
            $buttons .= $button;
        }

        return $buttons;
    }
}
