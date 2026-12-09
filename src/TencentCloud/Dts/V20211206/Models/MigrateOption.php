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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Translation option, which provides a series of configuration information such as how the task performs the migration.
 *
 * @method DatabaseTableObject getDatabaseTable() Obtain <p>Migration object option, which specifies the database and table objects to be migrated by the migration service.</p>
 * @method void setDatabaseTable(DatabaseTableObject $DatabaseTable) Set <p>Migration object option, which specifies the database and table objects to be migrated by the migration service.</p>
 * @method string getMigrateType() Obtain <p>Migration type. Valid values: full (full migration), structure (structure migration), and fullAndIncrement (full and incremental migration). Default value: fullAndIncrement. Note that redis and keewidb only support the fullAndIncrement type.</p>
 * @method void setMigrateType(string $MigrateType) Set <p>Migration type. Valid values: full (full migration), structure (structure migration), and fullAndIncrement (full and incremental migration). Default value: fullAndIncrement. Note that redis and keewidb only support the fullAndIncrement type.</p>
 * @method ConsistencyOption getConsistency() Obtain <p>Data consistency check option. By default, consistency check is disabled.</p>
 * @method void setConsistency(ConsistencyOption $Consistency) Set <p>Data consistency check option. By default, consistency check is disabled.</p>
 * @method boolean getIsMigrateAccount() Obtain <p>Specifies whether to migrate accounts. Valid values: true (migrate accounts) and false (do not migrate accounts).</p>
 * @method void setIsMigrateAccount(boolean $IsMigrateAccount) Set <p>Specifies whether to migrate accounts. Valid values: true (migrate accounts) and false (do not migrate accounts).</p>
 * @method boolean getIsOverrideRoot() Obtain <p>Specifies whether to use the Root account of the source database to overwrite the target database. Valid values: false (do not overwrite) and true (overwrite). This parameter should be set to false when migrating selected databases or tables or performing structure migration. Note that this parameter is only valid for legacy migration.</p>
 * @method void setIsOverrideRoot(boolean $IsOverrideRoot) Set <p>Specifies whether to use the Root account of the source database to overwrite the target database. Valid values: false (do not overwrite) and true (overwrite). This parameter should be set to false when migrating selected databases or tables or performing structure migration. Note that this parameter is only valid for legacy migration.</p>
 * @method boolean getIsDstReadOnly() Obtain <p>Specifies whether to set the target database to read-only during migration (only valid for mysql). Valid values: true (set to read-only) and false (do not set to read-only, default).</p>
 * @method void setIsDstReadOnly(boolean $IsDstReadOnly) Set <p>Specifies whether to set the target database to read-only during migration (only valid for mysql). Valid values: true (set to read-only) and false (do not set to read-only, default).</p>
 * @method array getExtraAttr() Obtain <p>Other additional information. Extra parameters can be set for specific databases.<br>For Redis, the following parameters can be defined:<br>[&quot;DstWriteMode&quot;:normal,     Target database write mode. Valid values: clearData (clear the data of the target instance), overwrite (execute the task in overwrite mode), and normal (require the target database to be empty; otherwise, the check fails). If not specified, the task is executed in overwrite mode by default.    &quot;IsDstReadOnly&quot;:true,     Specifies whether to set the target database to read-only during migration. Valid values: true (set to read-only) and false (do not set to read-only).     &quot;ClientOutputBufferHardLimit&quot;:512,     Hard capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferSoftLimit&quot;:512,     Soft capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferPersistTime&quot;:60, Duration of the soft limit of the replica buffer (seconds).     &quot;ReplBacklogSize&quot;:512,     Capacity limit of the ring buffer (MB).     &quot;ReplTimeout&quot;:120,        Replication timeout (seconds).     &quot;IsExpireKey&quot;:&quot;true&quot;, Automatically evicts expired keys.]</p><p>For Tidb, the following parameters can be defined:<br>[&quot;tidb_increment_enable&quot;:true,     Incremental migration switch. Valid values: true (enable incremental migration, and the platform extracts the user-created Kafka configuration from the following ticdc_kafka_* fields) and false or not passed (only perform structure and full migration, and ignore all ticdc_kafka_* fields). The value must strictly match the string true (case-insensitive) to enable incremental migration.    &quot;ticdc_kafka_broker&quot;:&quot;1.1.1.1:9092&quot;,     Kafka broker address for TiCDC output (user-created Kafka; the platform is not responsible for creating or reclaiming topics). Required when incremental migration is enabled.    &quot;ticdc_kafka_topic&quot;:&quot;tidb_topic&quot;,     Kafka topic for TiCDC output. Required when incremental migration is enabled (optional for connectivity test scenarios).    &quot;ticdc_kafka_data_format&quot;:&quot;open-protocol&quot;,     Data format. Valid values: open-protocol (default if not passed) and canal-json. Other values fail the check.    &quot;ticdc_kafka_security_protocol&quot;:&quot;PLAINTEXT&quot;,     Transport layer security protocol. Valid values: PLAINTEXT (default, no authentication, and the following authentication fields are ignored), SASL_PLAINTEXT, and SASL_SSL. Other values fail the check.    &quot;ticdc_kafka_sasl_mechanism&quot;:&quot;SCRAM-SHA-256&quot;,     SASL authentication mechanism. Valid values: SCRAM-SHA-256 and SCRAM-SHA-512. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_username&quot;:&quot;user&quot;,     Kafka SASL username. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_password&quot;:&quot;password&quot;,     Kafka SASL password. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL (not trimmed, leading and trailing spaces are allowed).    &quot;ticdc_kafka_ssl_ca_base64_content&quot;:&quot;base64 string&quot;,     Base64-encoded CA certificate content. Only used when security_protocol=SASL_SSL. Optional (empty means trusting the system root certificates).]</p>
 * @method void setExtraAttr(array $ExtraAttr) Set <p>Other additional information. Extra parameters can be set for specific databases.<br>For Redis, the following parameters can be defined:<br>[&quot;DstWriteMode&quot;:normal,     Target database write mode. Valid values: clearData (clear the data of the target instance), overwrite (execute the task in overwrite mode), and normal (require the target database to be empty; otherwise, the check fails). If not specified, the task is executed in overwrite mode by default.    &quot;IsDstReadOnly&quot;:true,     Specifies whether to set the target database to read-only during migration. Valid values: true (set to read-only) and false (do not set to read-only).     &quot;ClientOutputBufferHardLimit&quot;:512,     Hard capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferSoftLimit&quot;:512,     Soft capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferPersistTime&quot;:60, Duration of the soft limit of the replica buffer (seconds).     &quot;ReplBacklogSize&quot;:512,     Capacity limit of the ring buffer (MB).     &quot;ReplTimeout&quot;:120,        Replication timeout (seconds).     &quot;IsExpireKey&quot;:&quot;true&quot;, Automatically evicts expired keys.]</p><p>For Tidb, the following parameters can be defined:<br>[&quot;tidb_increment_enable&quot;:true,     Incremental migration switch. Valid values: true (enable incremental migration, and the platform extracts the user-created Kafka configuration from the following ticdc_kafka_* fields) and false or not passed (only perform structure and full migration, and ignore all ticdc_kafka_* fields). The value must strictly match the string true (case-insensitive) to enable incremental migration.    &quot;ticdc_kafka_broker&quot;:&quot;1.1.1.1:9092&quot;,     Kafka broker address for TiCDC output (user-created Kafka; the platform is not responsible for creating or reclaiming topics). Required when incremental migration is enabled.    &quot;ticdc_kafka_topic&quot;:&quot;tidb_topic&quot;,     Kafka topic for TiCDC output. Required when incremental migration is enabled (optional for connectivity test scenarios).    &quot;ticdc_kafka_data_format&quot;:&quot;open-protocol&quot;,     Data format. Valid values: open-protocol (default if not passed) and canal-json. Other values fail the check.    &quot;ticdc_kafka_security_protocol&quot;:&quot;PLAINTEXT&quot;,     Transport layer security protocol. Valid values: PLAINTEXT (default, no authentication, and the following authentication fields are ignored), SASL_PLAINTEXT, and SASL_SSL. Other values fail the check.    &quot;ticdc_kafka_sasl_mechanism&quot;:&quot;SCRAM-SHA-256&quot;,     SASL authentication mechanism. Valid values: SCRAM-SHA-256 and SCRAM-SHA-512. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_username&quot;:&quot;user&quot;,     Kafka SASL username. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_password&quot;:&quot;password&quot;,     Kafka SASL password. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL (not trimmed, leading and trailing spaces are allowed).    &quot;ticdc_kafka_ssl_ca_base64_content&quot;:&quot;base64 string&quot;,     Base64-encoded CA certificate content. Only used when security_protocol=SASL_SSL. Optional (empty means trusting the system root certificates).]</p>
 * @method string getMigrateWay() Obtain <p>pgsql migration category. Valid values: logical (logical migration) and physical (physical migration).</p>
 * @method void setMigrateWay(string $MigrateWay) Set <p>pgsql migration category. Valid values: logical (logical migration) and physical (physical migration).</p>
 * @method RateLimit getRateLimit() Obtain <p>Rate limiting parameters in the migration configuration phase.</p>
 * @method void setRateLimit(RateLimit $RateLimit) Set <p>Rate limiting parameters in the migration configuration phase.</p>
 * @method SkipDdlOnError getSkipDdlOnError() Obtain <p>DDL policy for skipping errors.</p>
 * @method void setSkipDdlOnError(SkipDdlOnError $SkipDdlOnError) Set <p>DDL policy for skipping errors.</p>
 * @method array getAccountList() Obtain <p>Account list.</p>
 * @method void setAccountList(array $AccountList) Set <p>Account list.</p>
 */
class MigrateOption extends AbstractModel
{
    /**
     * @var DatabaseTableObject <p>Migration object option, which specifies the database and table objects to be migrated by the migration service.</p>
     */
    public $DatabaseTable;

    /**
     * @var string <p>Migration type. Valid values: full (full migration), structure (structure migration), and fullAndIncrement (full and incremental migration). Default value: fullAndIncrement. Note that redis and keewidb only support the fullAndIncrement type.</p>
     */
    public $MigrateType;

    /**
     * @var ConsistencyOption <p>Data consistency check option. By default, consistency check is disabled.</p>
     */
    public $Consistency;

    /**
     * @var boolean <p>Specifies whether to migrate accounts. Valid values: true (migrate accounts) and false (do not migrate accounts).</p>
     */
    public $IsMigrateAccount;

    /**
     * @var boolean <p>Specifies whether to use the Root account of the source database to overwrite the target database. Valid values: false (do not overwrite) and true (overwrite). This parameter should be set to false when migrating selected databases or tables or performing structure migration. Note that this parameter is only valid for legacy migration.</p>
     */
    public $IsOverrideRoot;

    /**
     * @var boolean <p>Specifies whether to set the target database to read-only during migration (only valid for mysql). Valid values: true (set to read-only) and false (do not set to read-only, default).</p>
     */
    public $IsDstReadOnly;

    /**
     * @var array <p>Other additional information. Extra parameters can be set for specific databases.<br>For Redis, the following parameters can be defined:<br>[&quot;DstWriteMode&quot;:normal,     Target database write mode. Valid values: clearData (clear the data of the target instance), overwrite (execute the task in overwrite mode), and normal (require the target database to be empty; otherwise, the check fails). If not specified, the task is executed in overwrite mode by default.    &quot;IsDstReadOnly&quot;:true,     Specifies whether to set the target database to read-only during migration. Valid values: true (set to read-only) and false (do not set to read-only).     &quot;ClientOutputBufferHardLimit&quot;:512,     Hard capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferSoftLimit&quot;:512,     Soft capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferPersistTime&quot;:60, Duration of the soft limit of the replica buffer (seconds).     &quot;ReplBacklogSize&quot;:512,     Capacity limit of the ring buffer (MB).     &quot;ReplTimeout&quot;:120,        Replication timeout (seconds).     &quot;IsExpireKey&quot;:&quot;true&quot;, Automatically evicts expired keys.]</p><p>For Tidb, the following parameters can be defined:<br>[&quot;tidb_increment_enable&quot;:true,     Incremental migration switch. Valid values: true (enable incremental migration, and the platform extracts the user-created Kafka configuration from the following ticdc_kafka_* fields) and false or not passed (only perform structure and full migration, and ignore all ticdc_kafka_* fields). The value must strictly match the string true (case-insensitive) to enable incremental migration.    &quot;ticdc_kafka_broker&quot;:&quot;1.1.1.1:9092&quot;,     Kafka broker address for TiCDC output (user-created Kafka; the platform is not responsible for creating or reclaiming topics). Required when incremental migration is enabled.    &quot;ticdc_kafka_topic&quot;:&quot;tidb_topic&quot;,     Kafka topic for TiCDC output. Required when incremental migration is enabled (optional for connectivity test scenarios).    &quot;ticdc_kafka_data_format&quot;:&quot;open-protocol&quot;,     Data format. Valid values: open-protocol (default if not passed) and canal-json. Other values fail the check.    &quot;ticdc_kafka_security_protocol&quot;:&quot;PLAINTEXT&quot;,     Transport layer security protocol. Valid values: PLAINTEXT (default, no authentication, and the following authentication fields are ignored), SASL_PLAINTEXT, and SASL_SSL. Other values fail the check.    &quot;ticdc_kafka_sasl_mechanism&quot;:&quot;SCRAM-SHA-256&quot;,     SASL authentication mechanism. Valid values: SCRAM-SHA-256 and SCRAM-SHA-512. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_username&quot;:&quot;user&quot;,     Kafka SASL username. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_password&quot;:&quot;password&quot;,     Kafka SASL password. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL (not trimmed, leading and trailing spaces are allowed).    &quot;ticdc_kafka_ssl_ca_base64_content&quot;:&quot;base64 string&quot;,     Base64-encoded CA certificate content. Only used when security_protocol=SASL_SSL. Optional (empty means trusting the system root certificates).]</p>
     */
    public $ExtraAttr;

    /**
     * @var string <p>pgsql migration category. Valid values: logical (logical migration) and physical (physical migration).</p>
     */
    public $MigrateWay;

    /**
     * @var RateLimit <p>Rate limiting parameters in the migration configuration phase.</p>
     */
    public $RateLimit;

    /**
     * @var SkipDdlOnError <p>DDL policy for skipping errors.</p>
     */
    public $SkipDdlOnError;

    /**
     * @var array <p>Account list.</p>
     */
    public $AccountList;

    /**
     * @param DatabaseTableObject $DatabaseTable <p>Migration object option, which specifies the database and table objects to be migrated by the migration service.</p>
     * @param string $MigrateType <p>Migration type. Valid values: full (full migration), structure (structure migration), and fullAndIncrement (full and incremental migration). Default value: fullAndIncrement. Note that redis and keewidb only support the fullAndIncrement type.</p>
     * @param ConsistencyOption $Consistency <p>Data consistency check option. By default, consistency check is disabled.</p>
     * @param boolean $IsMigrateAccount <p>Specifies whether to migrate accounts. Valid values: true (migrate accounts) and false (do not migrate accounts).</p>
     * @param boolean $IsOverrideRoot <p>Specifies whether to use the Root account of the source database to overwrite the target database. Valid values: false (do not overwrite) and true (overwrite). This parameter should be set to false when migrating selected databases or tables or performing structure migration. Note that this parameter is only valid for legacy migration.</p>
     * @param boolean $IsDstReadOnly <p>Specifies whether to set the target database to read-only during migration (only valid for mysql). Valid values: true (set to read-only) and false (do not set to read-only, default).</p>
     * @param array $ExtraAttr <p>Other additional information. Extra parameters can be set for specific databases.<br>For Redis, the following parameters can be defined:<br>[&quot;DstWriteMode&quot;:normal,     Target database write mode. Valid values: clearData (clear the data of the target instance), overwrite (execute the task in overwrite mode), and normal (require the target database to be empty; otherwise, the check fails). If not specified, the task is executed in overwrite mode by default.    &quot;IsDstReadOnly&quot;:true,     Specifies whether to set the target database to read-only during migration. Valid values: true (set to read-only) and false (do not set to read-only).     &quot;ClientOutputBufferHardLimit&quot;:512,     Hard capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferSoftLimit&quot;:512,     Soft capacity limit of the replica buffer (MB).     &quot;ClientOutputBufferPersistTime&quot;:60, Duration of the soft limit of the replica buffer (seconds).     &quot;ReplBacklogSize&quot;:512,     Capacity limit of the ring buffer (MB).     &quot;ReplTimeout&quot;:120,        Replication timeout (seconds).     &quot;IsExpireKey&quot;:&quot;true&quot;, Automatically evicts expired keys.]</p><p>For Tidb, the following parameters can be defined:<br>[&quot;tidb_increment_enable&quot;:true,     Incremental migration switch. Valid values: true (enable incremental migration, and the platform extracts the user-created Kafka configuration from the following ticdc_kafka_* fields) and false or not passed (only perform structure and full migration, and ignore all ticdc_kafka_* fields). The value must strictly match the string true (case-insensitive) to enable incremental migration.    &quot;ticdc_kafka_broker&quot;:&quot;1.1.1.1:9092&quot;,     Kafka broker address for TiCDC output (user-created Kafka; the platform is not responsible for creating or reclaiming topics). Required when incremental migration is enabled.    &quot;ticdc_kafka_topic&quot;:&quot;tidb_topic&quot;,     Kafka topic for TiCDC output. Required when incremental migration is enabled (optional for connectivity test scenarios).    &quot;ticdc_kafka_data_format&quot;:&quot;open-protocol&quot;,     Data format. Valid values: open-protocol (default if not passed) and canal-json. Other values fail the check.    &quot;ticdc_kafka_security_protocol&quot;:&quot;PLAINTEXT&quot;,     Transport layer security protocol. Valid values: PLAINTEXT (default, no authentication, and the following authentication fields are ignored), SASL_PLAINTEXT, and SASL_SSL. Other values fail the check.    &quot;ticdc_kafka_sasl_mechanism&quot;:&quot;SCRAM-SHA-256&quot;,     SASL authentication mechanism. Valid values: SCRAM-SHA-256 and SCRAM-SHA-512. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_username&quot;:&quot;user&quot;,     Kafka SASL username. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL.    &quot;ticdc_kafka_password&quot;:&quot;password&quot;,     Kafka SASL password. Required when security_protocol is SASL_PLAINTEXT or SASL_SSL (not trimmed, leading and trailing spaces are allowed).    &quot;ticdc_kafka_ssl_ca_base64_content&quot;:&quot;base64 string&quot;,     Base64-encoded CA certificate content. Only used when security_protocol=SASL_SSL. Optional (empty means trusting the system root certificates).]</p>
     * @param string $MigrateWay <p>pgsql migration category. Valid values: logical (logical migration) and physical (physical migration).</p>
     * @param RateLimit $RateLimit <p>Rate limiting parameters in the migration configuration phase.</p>
     * @param SkipDdlOnError $SkipDdlOnError <p>DDL policy for skipping errors.</p>
     * @param array $AccountList <p>Account list.</p>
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
        if (array_key_exists("DatabaseTable",$param) and $param["DatabaseTable"] !== null) {
            $this->DatabaseTable = new DatabaseTableObject();
            $this->DatabaseTable->deserialize($param["DatabaseTable"]);
        }

        if (array_key_exists("MigrateType",$param) and $param["MigrateType"] !== null) {
            $this->MigrateType = $param["MigrateType"];
        }

        if (array_key_exists("Consistency",$param) and $param["Consistency"] !== null) {
            $this->Consistency = new ConsistencyOption();
            $this->Consistency->deserialize($param["Consistency"]);
        }

        if (array_key_exists("IsMigrateAccount",$param) and $param["IsMigrateAccount"] !== null) {
            $this->IsMigrateAccount = $param["IsMigrateAccount"];
        }

        if (array_key_exists("IsOverrideRoot",$param) and $param["IsOverrideRoot"] !== null) {
            $this->IsOverrideRoot = $param["IsOverrideRoot"];
        }

        if (array_key_exists("IsDstReadOnly",$param) and $param["IsDstReadOnly"] !== null) {
            $this->IsDstReadOnly = $param["IsDstReadOnly"];
        }

        if (array_key_exists("ExtraAttr",$param) and $param["ExtraAttr"] !== null) {
            $this->ExtraAttr = [];
            foreach ($param["ExtraAttr"] as $key => $value){
                $obj = new KeyValuePairOption();
                $obj->deserialize($value);
                array_push($this->ExtraAttr, $obj);
            }
        }

        if (array_key_exists("MigrateWay",$param) and $param["MigrateWay"] !== null) {
            $this->MigrateWay = $param["MigrateWay"];
        }

        if (array_key_exists("RateLimit",$param) and $param["RateLimit"] !== null) {
            $this->RateLimit = new RateLimit();
            $this->RateLimit->deserialize($param["RateLimit"]);
        }

        if (array_key_exists("SkipDdlOnError",$param) and $param["SkipDdlOnError"] !== null) {
            $this->SkipDdlOnError = new SkipDdlOnError();
            $this->SkipDdlOnError->deserialize($param["SkipDdlOnError"]);
        }

        if (array_key_exists("AccountList",$param) and $param["AccountList"] !== null) {
            $this->AccountList = [];
            foreach ($param["AccountList"] as $key => $value){
                $obj = new AccountOption();
                $obj->deserialize($value);
                array_push($this->AccountList, $obj);
            }
        }
    }
}
