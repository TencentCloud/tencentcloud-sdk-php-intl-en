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
 * Brief metric.
 *
 * @method string getId() Obtain Metric ID
 * @method void setId(string $Id) Set Metric ID
 * @method string getName() Obtain Metric Name
 * @method void setName(string $Name) Set Metric Name
 * @method string getLabel() Obtain Metric label.
 * @method void setLabel(string $Label) Set Metric label.
 * @method string getDescription() Obtain Metric business caliber.
 * @method void setDescription(string $Description) Set Metric business caliber.
 * @method string getCalculateDescription() Obtain Metric technical caliber.
 * @method void setCalculateDescription(string $CalculateDescription) Set Metric technical caliber.
 * @method string getNote() Obtain Metric remarks.
 * @method void setNote(string $Note) Set Metric remarks.
 * @method integer getMetricLevel() Obtain Metric level: 0-Undefined 1-T1 2-T2 3-T3
 * @method void setMetricLevel(integer $MetricLevel) Set Metric level: 0-Undefined 1-T1 2-T2 3-T3
 * @method integer getType() Obtain Metric type: 0-Simple metric 1-Derived metric 2-Conversion metric 3-Ratio metric 4-Cumulative metric, etc.
 * @method void setType(integer $Type) Set Metric type: 0-Simple metric 1-Derived metric 2-Conversion metric 3-Ratio metric 4-Cumulative metric, etc.
 * @method string getDevelopOwnerId() Obtain Technical owner ID.
 * @method void setDevelopOwnerId(string $DevelopOwnerId) Set Technical owner ID.
 * @method string getDevelopOwnerName() Obtain Technical owner name.
 * @method void setDevelopOwnerName(string $DevelopOwnerName) Set Technical owner name.
 * @method string getBusinessOwnerId() Obtain Business owner ID.
 * @method void setBusinessOwnerId(string $BusinessOwnerId) Set Business owner ID.
 * @method string getBusinessOwnerName() Obtain Business owner name.
 * @method void setBusinessOwnerName(string $BusinessOwnerName) Set Business owner name.
 * @method integer getMetadataStatus() Obtain Metadata status: 3-Draft 1-Published 2-Offline
 * @method void setMetadataStatus(integer $MetadataStatus) Set Metadata status: 3-Draft 1-Published 2-Offline
 * @method string getIndex() Obtain Metric initial index.
 * @method void setIndex(string $Index) Set Metric initial index.
 * @method OffsetWindowVO getOffsetWindow() Obtain Offset window.
 * @method void setOffsetWindow(OffsetWindowVO $OffsetWindow) Set Offset window.
 * @method string getFilter() Obtain Metric filter conditions.
 * @method void setFilter(string $Filter) Set Metric filter conditions.
 * @method string getSourceId() Obtain Source ID.
 * @method void setSourceId(string $SourceId) Set Source ID.
 * @method array getRelatedSourceIdList() Obtain List of source IDs of dependent metrics.
 * @method void setRelatedSourceIdList(array $RelatedSourceIdList) Set List of source IDs of dependent metrics.
 * @method string getLogicalViewId() Obtain <p>Logical view ID (either this or SourceId is required; it has a value when SourceCategory=1)</p>
 * @method void setLogicalViewId(string $LogicalViewId) Set <p>Logical view ID (either this or SourceId is required; it has a value when SourceCategory=1)</p>
 * @method integer getSourceCategory() Obtain <p>Source type: 0-Data source table 1-Logical view</p>
 * @method void setSourceCategory(integer $SourceCategory) Set <p>Source type: 0-Data source table 1-Logical view</p>
 * @method array getRelatedLogicalViewIdList() Obtain <p>List of LogicalViewIds of dependent simple metrics (only derived metrics have values; this is complementary to RelatedSourceIdList: a derived metric can depend on both data table metrics and logical view metrics, so the frontend needs to read both lists to obtain the complete set of dependency sources)</p>
 * @method void setRelatedLogicalViewIdList(array $RelatedLogicalViewIdList) Set <p>List of LogicalViewIds of dependent simple metrics (only derived metrics have values; this is complementary to RelatedSourceIdList: a derived metric can depend on both data table metrics and logical view metrics, so the frontend needs to read both lists to obtain the complete set of dependency sources)</p>
 */
class SimpleMetricVO extends AbstractModel
{
    /**
     * @var string Metric ID
     */
    public $Id;

    /**
     * @var string Metric Name
     */
    public $Name;

    /**
     * @var string Metric label.
     */
    public $Label;

    /**
     * @var string Metric business caliber.
     */
    public $Description;

    /**
     * @var string Metric technical caliber.
     */
    public $CalculateDescription;

    /**
     * @var string Metric remarks.
     */
    public $Note;

    /**
     * @var integer Metric level: 0-Undefined 1-T1 2-T2 3-T3
     */
    public $MetricLevel;

    /**
     * @var integer Metric type: 0-Simple metric 1-Derived metric 2-Conversion metric 3-Ratio metric 4-Cumulative metric, etc.
     */
    public $Type;

    /**
     * @var string Technical owner ID.
     */
    public $DevelopOwnerId;

    /**
     * @var string Technical owner name.
     */
    public $DevelopOwnerName;

    /**
     * @var string Business owner ID.
     */
    public $BusinessOwnerId;

    /**
     * @var string Business owner name.
     */
    public $BusinessOwnerName;

    /**
     * @var integer Metadata status: 3-Draft 1-Published 2-Offline
     */
    public $MetadataStatus;

    /**
     * @var string Metric initial index.
     */
    public $Index;

    /**
     * @var OffsetWindowVO Offset window.
     */
    public $OffsetWindow;

    /**
     * @var string Metric filter conditions.
     */
    public $Filter;

    /**
     * @var string Source ID.
     */
    public $SourceId;

    /**
     * @var array List of source IDs of dependent metrics.
     */
    public $RelatedSourceIdList;

    /**
     * @var string <p>Logical view ID (either this or SourceId is required; it has a value when SourceCategory=1)</p>
     */
    public $LogicalViewId;

    /**
     * @var integer <p>Source type: 0-Data source table 1-Logical view</p>
     */
    public $SourceCategory;

    /**
     * @var array <p>List of LogicalViewIds of dependent simple metrics (only derived metrics have values; this is complementary to RelatedSourceIdList: a derived metric can depend on both data table metrics and logical view metrics, so the frontend needs to read both lists to obtain the complete set of dependency sources)</p>
     */
    public $RelatedLogicalViewIdList;

    /**
     * @param string $Id Metric ID
     * @param string $Name Metric Name
     * @param string $Label Metric label.
     * @param string $Description Metric business caliber.
     * @param string $CalculateDescription Metric technical caliber.
     * @param string $Note Metric remarks.
     * @param integer $MetricLevel Metric level: 0-Undefined 1-T1 2-T2 3-T3
     * @param integer $Type Metric type: 0-Simple metric 1-Derived metric 2-Conversion metric 3-Ratio metric 4-Cumulative metric, etc.
     * @param string $DevelopOwnerId Technical owner ID.
     * @param string $DevelopOwnerName Technical owner name.
     * @param string $BusinessOwnerId Business owner ID.
     * @param string $BusinessOwnerName Business owner name.
     * @param integer $MetadataStatus Metadata status: 3-Draft 1-Published 2-Offline
     * @param string $Index Metric initial index.
     * @param OffsetWindowVO $OffsetWindow Offset window.
     * @param string $Filter Metric filter conditions.
     * @param string $SourceId Source ID.
     * @param array $RelatedSourceIdList List of source IDs of dependent metrics.
     * @param string $LogicalViewId <p>Logical view ID (either this or SourceId is required; it has a value when SourceCategory=1)</p>
     * @param integer $SourceCategory <p>Source type: 0-Data source table 1-Logical view</p>
     * @param array $RelatedLogicalViewIdList <p>List of LogicalViewIds of dependent simple metrics (only derived metrics have values; this is complementary to RelatedSourceIdList: a derived metric can depend on both data table metrics and logical view metrics, so the frontend needs to read both lists to obtain the complete set of dependency sources)</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("CalculateDescription",$param) and $param["CalculateDescription"] !== null) {
            $this->CalculateDescription = $param["CalculateDescription"];
        }

        if (array_key_exists("Note",$param) and $param["Note"] !== null) {
            $this->Note = $param["Note"];
        }

        if (array_key_exists("MetricLevel",$param) and $param["MetricLevel"] !== null) {
            $this->MetricLevel = $param["MetricLevel"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("DevelopOwnerId",$param) and $param["DevelopOwnerId"] !== null) {
            $this->DevelopOwnerId = $param["DevelopOwnerId"];
        }

        if (array_key_exists("DevelopOwnerName",$param) and $param["DevelopOwnerName"] !== null) {
            $this->DevelopOwnerName = $param["DevelopOwnerName"];
        }

        if (array_key_exists("BusinessOwnerId",$param) and $param["BusinessOwnerId"] !== null) {
            $this->BusinessOwnerId = $param["BusinessOwnerId"];
        }

        if (array_key_exists("BusinessOwnerName",$param) and $param["BusinessOwnerName"] !== null) {
            $this->BusinessOwnerName = $param["BusinessOwnerName"];
        }

        if (array_key_exists("MetadataStatus",$param) and $param["MetadataStatus"] !== null) {
            $this->MetadataStatus = $param["MetadataStatus"];
        }

        if (array_key_exists("Index",$param) and $param["Index"] !== null) {
            $this->Index = $param["Index"];
        }

        if (array_key_exists("OffsetWindow",$param) and $param["OffsetWindow"] !== null) {
            $this->OffsetWindow = new OffsetWindowVO();
            $this->OffsetWindow->deserialize($param["OffsetWindow"]);
        }

        if (array_key_exists("Filter",$param) and $param["Filter"] !== null) {
            $this->Filter = $param["Filter"];
        }

        if (array_key_exists("SourceId",$param) and $param["SourceId"] !== null) {
            $this->SourceId = $param["SourceId"];
        }

        if (array_key_exists("RelatedSourceIdList",$param) and $param["RelatedSourceIdList"] !== null) {
            $this->RelatedSourceIdList = $param["RelatedSourceIdList"];
        }

        if (array_key_exists("LogicalViewId",$param) and $param["LogicalViewId"] !== null) {
            $this->LogicalViewId = $param["LogicalViewId"];
        }

        if (array_key_exists("SourceCategory",$param) and $param["SourceCategory"] !== null) {
            $this->SourceCategory = $param["SourceCategory"];
        }

        if (array_key_exists("RelatedLogicalViewIdList",$param) and $param["RelatedLogicalViewIdList"] !== null) {
            $this->RelatedLogicalViewIdList = $param["RelatedLogicalViewIdList"];
        }
    }
}
