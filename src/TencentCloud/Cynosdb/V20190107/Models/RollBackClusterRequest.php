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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RollBackCluster request structure.
 *
 * @method string getClusterId() Obtain <p>Cluster ID.</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID.</p>
 * @method string getRollbackStrategy() Obtain <p>Rollback policy. timeRollback: roll back by point in time; snapRollback: roll back by backup file.</p>
 * @method void setRollbackStrategy(string $RollbackStrategy) Set <p>Rollback policy. timeRollback: roll back by point in time; snapRollback: roll back by backup file.</p>
 * @method integer getRollbackId() Obtain <p>Backup file ID.<br>Required when the rollback policy is snapRollback.</p>
 * @method void setRollbackId(integer $RollbackId) Set <p>Backup file ID.<br>Required when the rollback policy is snapRollback.</p>
 * @method string getExpectTime() Obtain <p>Expected rollback time.<br>Required when the rollback policy is timeRollback.</p>
 * @method void setExpectTime(string $ExpectTime) Set <p>Expected rollback time.<br>Required when the rollback policy is timeRollback.</p>
 * @method integer getExpectTimeThresh() Obtain <p>Expected threshold (deprecated).</p>
 * @method void setExpectTimeThresh(integer $ExpectTimeThresh) Set <p>Expected threshold (deprecated).</p>
 * @method array getRollbackDatabases() Obtain <p>List of databases to roll back</p>
 * @method void setRollbackDatabases(array $RollbackDatabases) Set <p>List of databases to roll back</p>
 * @method array getRollbackTables() Obtain <p>List of database tables to roll back</p>
 * @method void setRollbackTables(array $RollbackTables) Set <p>List of database tables to roll back</p>
 * @method string getRollbackMode() Obtain <p>Rollback mode by point in time. full: normal; db: fast; table: ultra-fast. Default value: full.</p>
 * @method void setRollbackMode(string $RollbackMode) Set <p>Rollback mode by point in time. full: normal; db: fast; table: ultra-fast. Default value: full.</p>
 * @method string getVaultId() Obtain <p>Vault id</p>
 * @method void setVaultId(string $VaultId) Set <p>Vault id</p>
 */
class RollBackClusterRequest extends AbstractModel
{
    /**
     * @var string <p>Cluster ID.</p>
     */
    public $ClusterId;

    /**
     * @var string <p>Rollback policy. timeRollback: roll back by point in time; snapRollback: roll back by backup file.</p>
     */
    public $RollbackStrategy;

    /**
     * @var integer <p>Backup file ID.<br>Required when the rollback policy is snapRollback.</p>
     */
    public $RollbackId;

    /**
     * @var string <p>Expected rollback time.<br>Required when the rollback policy is timeRollback.</p>
     */
    public $ExpectTime;

    /**
     * @var integer <p>Expected threshold (deprecated).</p>
     */
    public $ExpectTimeThresh;

    /**
     * @var array <p>List of databases to roll back</p>
     */
    public $RollbackDatabases;

    /**
     * @var array <p>List of database tables to roll back</p>
     */
    public $RollbackTables;

    /**
     * @var string <p>Rollback mode by point in time. full: normal; db: fast; table: ultra-fast. Default value: full.</p>
     */
    public $RollbackMode;

    /**
     * @var string <p>Vault id</p>
     */
    public $VaultId;

    /**
     * @param string $ClusterId <p>Cluster ID.</p>
     * @param string $RollbackStrategy <p>Rollback policy. timeRollback: roll back by point in time; snapRollback: roll back by backup file.</p>
     * @param integer $RollbackId <p>Backup file ID.<br>Required when the rollback policy is snapRollback.</p>
     * @param string $ExpectTime <p>Expected rollback time.<br>Required when the rollback policy is timeRollback.</p>
     * @param integer $ExpectTimeThresh <p>Expected threshold (deprecated).</p>
     * @param array $RollbackDatabases <p>List of databases to roll back</p>
     * @param array $RollbackTables <p>List of database tables to roll back</p>
     * @param string $RollbackMode <p>Rollback mode by point in time. full: normal; db: fast; table: ultra-fast. Default value: full.</p>
     * @param string $VaultId <p>Vault id</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("RollbackStrategy",$param) and $param["RollbackStrategy"] !== null) {
            $this->RollbackStrategy = $param["RollbackStrategy"];
        }

        if (array_key_exists("RollbackId",$param) and $param["RollbackId"] !== null) {
            $this->RollbackId = $param["RollbackId"];
        }

        if (array_key_exists("ExpectTime",$param) and $param["ExpectTime"] !== null) {
            $this->ExpectTime = $param["ExpectTime"];
        }

        if (array_key_exists("ExpectTimeThresh",$param) and $param["ExpectTimeThresh"] !== null) {
            $this->ExpectTimeThresh = $param["ExpectTimeThresh"];
        }

        if (array_key_exists("RollbackDatabases",$param) and $param["RollbackDatabases"] !== null) {
            $this->RollbackDatabases = [];
            foreach ($param["RollbackDatabases"] as $key => $value){
                $obj = new RollbackDatabase();
                $obj->deserialize($value);
                array_push($this->RollbackDatabases, $obj);
            }
        }

        if (array_key_exists("RollbackTables",$param) and $param["RollbackTables"] !== null) {
            $this->RollbackTables = [];
            foreach ($param["RollbackTables"] as $key => $value){
                $obj = new RollbackTable();
                $obj->deserialize($value);
                array_push($this->RollbackTables, $obj);
            }
        }

        if (array_key_exists("RollbackMode",$param) and $param["RollbackMode"] !== null) {
            $this->RollbackMode = $param["RollbackMode"];
        }

        if (array_key_exists("VaultId",$param) and $param["VaultId"] !== null) {
            $this->VaultId = $param["VaultId"];
        }
    }
}
