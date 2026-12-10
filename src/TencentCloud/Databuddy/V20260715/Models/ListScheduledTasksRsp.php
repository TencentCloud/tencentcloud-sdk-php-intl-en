<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Paged result of scheduled task list.
 *
 * @method array getTasks() Obtain <p>List of tasks on the current page.</p>
 * @method void setTasks(array $Tasks) Set <p>List of tasks on the current page.</p>
 * @method integer getTotal() Obtain <p>Total number of tasks that meet the filter criteria.</p>
 * @method void setTotal(integer $Total) Set <p>Total number of tasks that meet the filter criteria.</p>
 * @method integer getPage() Obtain <p>Current page number, starting from 1.</p>
 * @method void setPage(integer $Page) Set <p>Current page number, starting from 1.</p>
 * @method integer getPageSize() Obtain <p>Actual number of items per page.</p>
 * @method void setPageSize(integer $PageSize) Set <p>Actual number of items per page.</p>
 */
class ListScheduledTasksRsp extends AbstractModel
{
    /**
     * @var array <p>List of tasks on the current page.</p>
     */
    public $Tasks;

    /**
     * @var integer <p>Total number of tasks that meet the filter criteria.</p>
     */
    public $Total;

    /**
     * @var integer <p>Current page number, starting from 1.</p>
     */
    public $Page;

    /**
     * @var integer <p>Actual number of items per page.</p>
     */
    public $PageSize;

    /**
     * @param array $Tasks <p>List of tasks on the current page.</p>
     * @param integer $Total <p>Total number of tasks that meet the filter criteria.</p>
     * @param integer $Page <p>Current page number, starting from 1.</p>
     * @param integer $PageSize <p>Actual number of items per page.</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Tasks",$param) and $param["Tasks"] !== null) {
            $this->Tasks = [];
            foreach ($param["Tasks"] as $key => $value){
                $obj = new ScheduledTaskDetail();
                $obj->deserialize($value);
                array_push($this->Tasks, $obj);
            }
        }

        if (array_key_exists("Total",$param) and $param["Total"] !== null) {
            $this->Total = $param["Total"];
        }

        if (array_key_exists("Page",$param) and $param["Page"] !== null) {
            $this->Page = $param["Page"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }
    }
}
