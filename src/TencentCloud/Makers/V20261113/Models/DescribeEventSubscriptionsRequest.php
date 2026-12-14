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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeEventSubscriptions request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method integer getPageNumber() Obtain <p>Page number, starting from 1</p>
 * @method void setPageNumber(integer $PageNumber) Set <p>Page number, starting from 1</p>
 * @method integer getPageSize() Obtain <p>Number of entries per page. Valid values: 1 to 100</p>
 * @method void setPageSize(integer $PageSize) Set <p>Number of entries per page. Valid values: 1 to 100</p>
 * @method string getProjectId() Obtain <p>Filter by project ID. Returns records that subscribe to the specified project or to all projects</p>
 * @method void setProjectId(string $ProjectId) Set <p>Filter by project ID. Returns records that subscribe to the specified project or to all projects</p>
 * @method string getEventType() Obtain <p>Filter by event type. Returns subscriptions that include the specified event type. Valid values are the same as EventTypes in CreateEventSubscriptions</p>
 * @method void setEventType(string $EventType) Set <p>Filter by event type. Returns subscriptions that include the specified event type. Valid values are the same as EventTypes in CreateEventSubscriptions</p>
 * @method string getNotificationType() Obtain <p>Filter by notification method. Valid values: webhook (Webhook push) and internal (internal message)</p>
 * @method void setNotificationType(string $NotificationType) Set <p>Filter by notification method. Valid values: webhook (Webhook push) and internal (internal message)</p>
 * @method boolean getIsActive() Obtain <p>Filter by enabled status</p>
 * @method void setIsActive(boolean $IsActive) Set <p>Filter by enabled status</p>
 */
class DescribeEventSubscriptionsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var integer <p>Page number, starting from 1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>Number of entries per page. Valid values: 1 to 100</p>
     */
    public $PageSize;

    /**
     * @var string <p>Filter by project ID. Returns records that subscribe to the specified project or to all projects</p>
     */
    public $ProjectId;

    /**
     * @var string <p>Filter by event type. Returns subscriptions that include the specified event type. Valid values are the same as EventTypes in CreateEventSubscriptions</p>
     */
    public $EventType;

    /**
     * @var string <p>Filter by notification method. Valid values: webhook (Webhook push) and internal (internal message)</p>
     */
    public $NotificationType;

    /**
     * @var boolean <p>Filter by enabled status</p>
     */
    public $IsActive;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param integer $PageNumber <p>Page number, starting from 1</p>
     * @param integer $PageSize <p>Number of entries per page. Valid values: 1 to 100</p>
     * @param string $ProjectId <p>Filter by project ID. Returns records that subscribe to the specified project or to all projects</p>
     * @param string $EventType <p>Filter by event type. Returns subscriptions that include the specified event type. Valid values are the same as EventTypes in CreateEventSubscriptions</p>
     * @param string $NotificationType <p>Filter by notification method. Valid values: webhook (Webhook push) and internal (internal message)</p>
     * @param boolean $IsActive <p>Filter by enabled status</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("EventType",$param) and $param["EventType"] !== null) {
            $this->EventType = $param["EventType"];
        }

        if (array_key_exists("NotificationType",$param) and $param["NotificationType"] !== null) {
            $this->NotificationType = $param["NotificationType"];
        }

        if (array_key_exists("IsActive",$param) and $param["IsActive"] !== null) {
            $this->IsActive = $param["IsActive"];
        }
    }
}
