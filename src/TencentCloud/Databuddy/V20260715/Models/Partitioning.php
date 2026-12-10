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
 * Partition structure.
 *
 * @method string getStrategy() Obtain Conversion policy.
 * @method void setStrategy(string $Strategy) Set Conversion policy.
 * @method integer getNumBuckets() Obtain Bucket policy parameter.
 * @method void setNumBuckets(integer $NumBuckets) Set Bucket policy parameter.
 * @method array getFieldNames() Obtain Field name.
 * @method void setFieldNames(array $FieldNames) Set Field name.
 * @method integer getWidth() Obtain Policy parameter.
 * @method void setWidth(integer $Width) Set Policy parameter.
 * @method array getFieldName() Obtain Field name.
 * @method void setFieldName(array $FieldName) Set Field name.
 * @method SingleFieldPartitioning getYearPartitioning() Obtain Yearly partitioning policy.
 * @method void setYearPartitioning(SingleFieldPartitioning $YearPartitioning) Set Yearly partitioning policy.
 * @method SingleFieldPartitioning getMonthPartitioning() Obtain Monthly partitioning policy.
 * @method void setMonthPartitioning(SingleFieldPartitioning $MonthPartitioning) Set Monthly partitioning policy.
 * @method SingleFieldPartitioning getDayPartitioning() Obtain Daily partitioning policy.
 * @method void setDayPartitioning(SingleFieldPartitioning $DayPartitioning) Set Daily partitioning policy.
 * @method SingleFieldPartitioning getHourPartitioning() Obtain Hourly partitioning policy.
 * @method void setHourPartitioning(SingleFieldPartitioning $HourPartitioning) Set Hourly partitioning policy.
 * @method SingleFieldPartitioning getIdentityPartitioning() Obtain Field-based partitioning policy.
 * @method void setIdentityPartitioning(SingleFieldPartitioning $IdentityPartitioning) Set Field-based partitioning policy.
 * @method ListPartitioning getListPartitioning() Obtain List partitioning policy.
 * @method void setListPartitioning(ListPartitioning $ListPartitioning) Set List partitioning policy.
 * @method RangePartitioning getRangePartitioning() Obtain Range partitioning policy.
 * @method void setRangePartitioning(RangePartitioning $RangePartitioning) Set Range partitioning policy.
 * @method BucketPartitioning getBucketPartitioning() Obtain Bucket partitioning policy.
 * @method void setBucketPartitioning(BucketPartitioning $BucketPartitioning) Set Bucket partitioning policy.
 * @method TruncatePartitioning getTruncatePartitioning() Obtain Truncated partitioning policy.
 * @method void setTruncatePartitioning(TruncatePartitioning $TruncatePartitioning) Set Truncated partitioning policy.
 */
class Partitioning extends AbstractModel
{
    /**
     * @var string Conversion policy.
     */
    public $Strategy;

    /**
     * @var integer Bucket policy parameter.
     */
    public $NumBuckets;

    /**
     * @var array Field name.
     */
    public $FieldNames;

    /**
     * @var integer Policy parameter.
     */
    public $Width;

    /**
     * @var array Field name.
     */
    public $FieldName;

    /**
     * @var SingleFieldPartitioning Yearly partitioning policy.
     */
    public $YearPartitioning;

    /**
     * @var SingleFieldPartitioning Monthly partitioning policy.
     */
    public $MonthPartitioning;

    /**
     * @var SingleFieldPartitioning Daily partitioning policy.
     */
    public $DayPartitioning;

    /**
     * @var SingleFieldPartitioning Hourly partitioning policy.
     */
    public $HourPartitioning;

    /**
     * @var SingleFieldPartitioning Field-based partitioning policy.
     */
    public $IdentityPartitioning;

    /**
     * @var ListPartitioning List partitioning policy.
     */
    public $ListPartitioning;

    /**
     * @var RangePartitioning Range partitioning policy.
     */
    public $RangePartitioning;

    /**
     * @var BucketPartitioning Bucket partitioning policy.
     */
    public $BucketPartitioning;

    /**
     * @var TruncatePartitioning Truncated partitioning policy.
     */
    public $TruncatePartitioning;

    /**
     * @param string $Strategy Conversion policy.
     * @param integer $NumBuckets Bucket policy parameter.
     * @param array $FieldNames Field name.
     * @param integer $Width Policy parameter.
     * @param array $FieldName Field name.
     * @param SingleFieldPartitioning $YearPartitioning Yearly partitioning policy.
     * @param SingleFieldPartitioning $MonthPartitioning Monthly partitioning policy.
     * @param SingleFieldPartitioning $DayPartitioning Daily partitioning policy.
     * @param SingleFieldPartitioning $HourPartitioning Hourly partitioning policy.
     * @param SingleFieldPartitioning $IdentityPartitioning Field-based partitioning policy.
     * @param ListPartitioning $ListPartitioning List partitioning policy.
     * @param RangePartitioning $RangePartitioning Range partitioning policy.
     * @param BucketPartitioning $BucketPartitioning Bucket partitioning policy.
     * @param TruncatePartitioning $TruncatePartitioning Truncated partitioning policy.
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
        if (array_key_exists("Strategy",$param) and $param["Strategy"] !== null) {
            $this->Strategy = $param["Strategy"];
        }

        if (array_key_exists("NumBuckets",$param) and $param["NumBuckets"] !== null) {
            $this->NumBuckets = $param["NumBuckets"];
        }

        if (array_key_exists("FieldNames",$param) and $param["FieldNames"] !== null) {
            $this->FieldNames = $param["FieldNames"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }

        if (array_key_exists("FieldName",$param) and $param["FieldName"] !== null) {
            $this->FieldName = $param["FieldName"];
        }

        if (array_key_exists("YearPartitioning",$param) and $param["YearPartitioning"] !== null) {
            $this->YearPartitioning = new SingleFieldPartitioning();
            $this->YearPartitioning->deserialize($param["YearPartitioning"]);
        }

        if (array_key_exists("MonthPartitioning",$param) and $param["MonthPartitioning"] !== null) {
            $this->MonthPartitioning = new SingleFieldPartitioning();
            $this->MonthPartitioning->deserialize($param["MonthPartitioning"]);
        }

        if (array_key_exists("DayPartitioning",$param) and $param["DayPartitioning"] !== null) {
            $this->DayPartitioning = new SingleFieldPartitioning();
            $this->DayPartitioning->deserialize($param["DayPartitioning"]);
        }

        if (array_key_exists("HourPartitioning",$param) and $param["HourPartitioning"] !== null) {
            $this->HourPartitioning = new SingleFieldPartitioning();
            $this->HourPartitioning->deserialize($param["HourPartitioning"]);
        }

        if (array_key_exists("IdentityPartitioning",$param) and $param["IdentityPartitioning"] !== null) {
            $this->IdentityPartitioning = new SingleFieldPartitioning();
            $this->IdentityPartitioning->deserialize($param["IdentityPartitioning"]);
        }

        if (array_key_exists("ListPartitioning",$param) and $param["ListPartitioning"] !== null) {
            $this->ListPartitioning = new ListPartitioning();
            $this->ListPartitioning->deserialize($param["ListPartitioning"]);
        }

        if (array_key_exists("RangePartitioning",$param) and $param["RangePartitioning"] !== null) {
            $this->RangePartitioning = new RangePartitioning();
            $this->RangePartitioning->deserialize($param["RangePartitioning"]);
        }

        if (array_key_exists("BucketPartitioning",$param) and $param["BucketPartitioning"] !== null) {
            $this->BucketPartitioning = new BucketPartitioning();
            $this->BucketPartitioning->deserialize($param["BucketPartitioning"]);
        }

        if (array_key_exists("TruncatePartitioning",$param) and $param["TruncatePartitioning"] !== null) {
            $this->TruncatePartitioning = new TruncatePartitioning();
            $this->TruncatePartitioning->deserialize($param["TruncatePartitioning"]);
        }
    }
}
