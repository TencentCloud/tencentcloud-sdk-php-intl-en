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
 * Training data configuration
 *
 * @method string getCatalog() Obtain Catalog name
 * @method void setCatalog(string $Catalog) Set Catalog name
 * @method string getSchema() Obtain Schema name
 * @method void setSchema(string $Schema) Set Schema name
 * @method string getTable() Obtain Table name
 * @method void setTable(string $Table) Set Table name
 * @method Label getTargetLabel() Obtain Target label column
 * @method void setTargetLabel(Label $TargetLabel) Set Target label column
 * @method array getDiscardedLabels() Obtain Ignored columns
 * @method void setDiscardedLabels(array $DiscardedLabels) Set Ignored columns
 * @method Label getPredictionLabel() Obtain Prediction column
 * @method void setPredictionLabel(Label $PredictionLabel) Set Prediction column
 * @method string getEvaluationInterval() Obtain Time interval unit
 * @method void setEvaluationInterval(string $EvaluationInterval) Set Time interval unit
 * @method integer getForecastHorizon() Obtain Time series step size
 * @method void setForecastHorizon(integer $ForecastHorizon) Set Time series step size
 * @method string getStorageCatalog() Obtain Result set Catalog name
 * @method void setStorageCatalog(string $StorageCatalog) Set Result set Catalog name
 * @method string getStorageSchema() Obtain Result set Schema name
 * @method void setStorageSchema(string $StorageSchema) Set Result set Schema name
 * @method string getStorageTable() Obtain Result set Table name
 * @method void setStorageTable(string $StorageTable) Set Result set Table name
 * @method array getSelectedLabels() Obtain Selected columns
 * @method void setSelectedLabels(array $SelectedLabels) Set Selected columns
 * @method array getFeatureLookup() Obtain Feature lookup configuration
 * @method void setFeatureLookup(array $FeatureLookup) Set Feature lookup configuration
 */
class TrainingData extends AbstractModel
{
    /**
     * @var string Catalog name
     */
    public $Catalog;

    /**
     * @var string Schema name
     */
    public $Schema;

    /**
     * @var string Table name
     */
    public $Table;

    /**
     * @var Label Target label column
     */
    public $TargetLabel;

    /**
     * @var array Ignored columns
     */
    public $DiscardedLabels;

    /**
     * @var Label Prediction column
     */
    public $PredictionLabel;

    /**
     * @var string Time interval unit
     */
    public $EvaluationInterval;

    /**
     * @var integer Time series step size
     */
    public $ForecastHorizon;

    /**
     * @var string Result set Catalog name
     */
    public $StorageCatalog;

    /**
     * @var string Result set Schema name
     */
    public $StorageSchema;

    /**
     * @var string Result set Table name
     */
    public $StorageTable;

    /**
     * @var array Selected columns
     */
    public $SelectedLabels;

    /**
     * @var array Feature lookup configuration
     */
    public $FeatureLookup;

    /**
     * @param string $Catalog Catalog name
     * @param string $Schema Schema name
     * @param string $Table Table name
     * @param Label $TargetLabel Target label column
     * @param array $DiscardedLabels Ignored columns
     * @param Label $PredictionLabel Prediction column
     * @param string $EvaluationInterval Time interval unit
     * @param integer $ForecastHorizon Time series step size
     * @param string $StorageCatalog Result set Catalog name
     * @param string $StorageSchema Result set Schema name
     * @param string $StorageTable Result set Table name
     * @param array $SelectedLabels Selected columns
     * @param array $FeatureLookup Feature lookup configuration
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
        if (array_key_exists("Catalog",$param) and $param["Catalog"] !== null) {
            $this->Catalog = $param["Catalog"];
        }

        if (array_key_exists("Schema",$param) and $param["Schema"] !== null) {
            $this->Schema = $param["Schema"];
        }

        if (array_key_exists("Table",$param) and $param["Table"] !== null) {
            $this->Table = $param["Table"];
        }

        if (array_key_exists("TargetLabel",$param) and $param["TargetLabel"] !== null) {
            $this->TargetLabel = new Label();
            $this->TargetLabel->deserialize($param["TargetLabel"]);
        }

        if (array_key_exists("DiscardedLabels",$param) and $param["DiscardedLabels"] !== null) {
            $this->DiscardedLabels = [];
            foreach ($param["DiscardedLabels"] as $key => $value){
                $obj = new Label();
                $obj->deserialize($value);
                array_push($this->DiscardedLabels, $obj);
            }
        }

        if (array_key_exists("PredictionLabel",$param) and $param["PredictionLabel"] !== null) {
            $this->PredictionLabel = new Label();
            $this->PredictionLabel->deserialize($param["PredictionLabel"]);
        }

        if (array_key_exists("EvaluationInterval",$param) and $param["EvaluationInterval"] !== null) {
            $this->EvaluationInterval = $param["EvaluationInterval"];
        }

        if (array_key_exists("ForecastHorizon",$param) and $param["ForecastHorizon"] !== null) {
            $this->ForecastHorizon = $param["ForecastHorizon"];
        }

        if (array_key_exists("StorageCatalog",$param) and $param["StorageCatalog"] !== null) {
            $this->StorageCatalog = $param["StorageCatalog"];
        }

        if (array_key_exists("StorageSchema",$param) and $param["StorageSchema"] !== null) {
            $this->StorageSchema = $param["StorageSchema"];
        }

        if (array_key_exists("StorageTable",$param) and $param["StorageTable"] !== null) {
            $this->StorageTable = $param["StorageTable"];
        }

        if (array_key_exists("SelectedLabels",$param) and $param["SelectedLabels"] !== null) {
            $this->SelectedLabels = [];
            foreach ($param["SelectedLabels"] as $key => $value){
                $obj = new Label();
                $obj->deserialize($value);
                array_push($this->SelectedLabels, $obj);
            }
        }

        if (array_key_exists("FeatureLookup",$param) and $param["FeatureLookup"] !== null) {
            $this->FeatureLookup = [];
            foreach ($param["FeatureLookup"] as $key => $value){
                $obj = new FeatureLookup();
                $obj->deserialize($value);
                array_push($this->FeatureLookup, $obj);
            }
        }
    }
}
