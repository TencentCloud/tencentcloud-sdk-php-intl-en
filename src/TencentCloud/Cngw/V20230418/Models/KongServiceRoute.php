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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * List of services and routes of the kong instance.
 *
 * @method KongServicePreview getService() Obtain <p>Service information.</p>
 * @method void setService(KongServicePreview $Service) Set <p>Service information.</p>
 * @method integer getRouteTotalCount() Obtain <p>Total number of routes.</p>
 * @method void setRouteTotalCount(integer $RouteTotalCount) Set <p>Total number of routes.</p>
 * @method boolean getRouteHasMore() Obtain <p>Indicates whether there are more routes.</p>
 * @method void setRouteHasMore(boolean $RouteHasMore) Set <p>Indicates whether there are more routes.</p>
 * @method array getRoutes() Obtain <p>List of routes.</p>
 * @method void setRoutes(array $Routes) Set <p>List of routes.</p>
 */
class KongServiceRoute extends AbstractModel
{
    /**
     * @var KongServicePreview <p>Service information.</p>
     */
    public $Service;

    /**
     * @var integer <p>Total number of routes.</p>
     */
    public $RouteTotalCount;

    /**
     * @var boolean <p>Indicates whether there are more routes.</p>
     */
    public $RouteHasMore;

    /**
     * @var array <p>List of routes.</p>
     */
    public $Routes;

    /**
     * @param KongServicePreview $Service <p>Service information.</p>
     * @param integer $RouteTotalCount <p>Total number of routes.</p>
     * @param boolean $RouteHasMore <p>Indicates whether there are more routes.</p>
     * @param array $Routes <p>List of routes.</p>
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
        if (array_key_exists("Service",$param) and $param["Service"] !== null) {
            $this->Service = new KongServicePreview();
            $this->Service->deserialize($param["Service"]);
        }

        if (array_key_exists("RouteTotalCount",$param) and $param["RouteTotalCount"] !== null) {
            $this->RouteTotalCount = $param["RouteTotalCount"];
        }

        if (array_key_exists("RouteHasMore",$param) and $param["RouteHasMore"] !== null) {
            $this->RouteHasMore = $param["RouteHasMore"];
        }

        if (array_key_exists("Routes",$param) and $param["Routes"] !== null) {
            $this->Routes = [];
            foreach ($param["Routes"] as $key => $value){
                $obj = new KongRoutePreview();
                $obj->deserialize($value);
                array_push($this->Routes, $obj);
            }
        }
    }
}
