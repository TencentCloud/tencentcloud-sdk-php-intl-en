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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * EDR alert details (including content JSON + asset/intelligence enrichment fields)
 *
 * @method integer getId() Obtain <p>Primary key ID</p>
 * @method void setId(integer $Id) Set <p>Primary key ID</p>
 * @method integer getAppId() Obtain <p>Tenant ID</p>
 * @method void setAppId(integer $AppId) Set <p>Tenant ID</p>
 * @method string getAlertId() Obtain <p>Unique alert ID</p>
 * @method void setAlertId(string $AlertId) Set <p>Unique alert ID</p>
 * @method string getAlertCategory() Obtain <p>Alert category (English enum: VIRUS_TROJAN/ABNORMAL_LOGIN/HOST_BEHAVIOR/NETWORK_BEHAVIOR/LINK_ENGINE)</p>
 * @method void setAlertCategory(string $AlertCategory) Set <p>Alert category (English enum: VIRUS_TROJAN/ABNORMAL_LOGIN/HOST_BEHAVIOR/NETWORK_BEHAVIOR/LINK_ENGINE)</p>
 * @method string getAlertSubType() Obtain <p>Alert subtype (English enum: MALWARE_FILE/MALWARE_PROCESS/RISK_LOGIN/BRUTE_FORCE/DNS/BASH/PRIV_ESCALATION/REVERSE_SHELL/NET_ATTACK/VUL_DEFENCE/MEMORY_SHELL_INJECT/MEMORY_SHELL_SCAN/MULTI_BEHAVIOR_ATTACK/ABNORMAL_K8S_API_REQUEST)</p><p>Enum values:</p><ul><li>MALWARE_FILE: Malicious file</li><li>MALWARE_PROCESS: Malicious process</li><li>RISK_LOGIN: Abnormal login</li><li>BRUTE_FORCE: Password cracking</li><li>MALICIOUS_REQUEST: Malicious request</li><li>HIGH_RISK_COMMAND: High-risk command</li><li>PRIVILEGE_ESCALATION: Local privilege escalation</li><li>REVERSE_SHELL: Reverse shell</li><li>NETWORK_ATTACK: Network attack</li><li>VUL_DEFENSE: Vulnerability defense</li><li>MEMORY_SHELL_INJECT: Memory shell injection</li><li>MEMORY_SHELL_SCAN: Memory shell scan</li><li>MULTI_BEHAVIOR_ATTACK: Multi-behavior attack</li><li>ABNORMAL_K8S_API_REQUEST: Abnormal K8s API request</li></ul>
 * @method void setAlertSubType(string $AlertSubType) Set <p>Alert subtype (English enum: MALWARE_FILE/MALWARE_PROCESS/RISK_LOGIN/BRUTE_FORCE/DNS/BASH/PRIV_ESCALATION/REVERSE_SHELL/NET_ATTACK/VUL_DEFENCE/MEMORY_SHELL_INJECT/MEMORY_SHELL_SCAN/MULTI_BEHAVIOR_ATTACK/ABNORMAL_K8S_API_REQUEST)</p><p>Enum values:</p><ul><li>MALWARE_FILE: Malicious file</li><li>MALWARE_PROCESS: Malicious process</li><li>RISK_LOGIN: Abnormal login</li><li>BRUTE_FORCE: Password cracking</li><li>MALICIOUS_REQUEST: Malicious request</li><li>HIGH_RISK_COMMAND: High-risk command</li><li>PRIVILEGE_ESCALATION: Local privilege escalation</li><li>REVERSE_SHELL: Reverse shell</li><li>NETWORK_ATTACK: Network attack</li><li>VUL_DEFENSE: Vulnerability defense</li><li>MEMORY_SHELL_INJECT: Memory shell injection</li><li>MEMORY_SHELL_SCAN: Memory shell scan</li><li>MULTI_BEHAVIOR_ATTACK: Multi-behavior attack</li><li>ABNORMAL_K8S_API_REQUEST: Abnormal K8s API request</li></ul>
 * @method string getRuleId() Obtain <p>Associated rule ID</p>
 * @method void setRuleId(string $RuleId) Set <p>Associated rule ID</p>
 * @method integer getRuleType() Obtain <p>Rule type: 0 - system rule, 1 - user-defined</p>
 * @method void setRuleType(integer $RuleType) Set <p>Rule type: 0 - system rule, 1 - user-defined</p>
 * @method string getLevel() Obtain <p>Alert severity (English enum: CRITICAL/HIGH/MEDIUM/LOW/INFO)</p>
 * @method void setLevel(string $Level) Set <p>Alert severity (English enum: CRITICAL/HIGH/MEDIUM/LOW/INFO)</p>
 * @method string getStatus() Obtain <p>Processing status (English enum: PENDING/PROCESSED/WHITELISTED/ISOLATED/CLEANED/IGNORED/ISOLATING/RESTORING/BLOCKED/DELETED)</p>
 * @method void setStatus(string $Status) Set <p>Processing status (English enum: PENDING/PROCESSED/WHITELISTED/ISOLATED/CLEANED/IGNORED/ISOLATING/RESTORING/BLOCKED/DELETED)</p>
 * @method string getAttackStage() Obtain <p>ATT&amp;CK attack phase</p>
 * @method void setAttackStage(string $AttackStage) Set <p>ATT&amp;CK attack phase</p>
 * @method string getDetectMode() Obtain <p>Detection mode (English enum: PRECISE/BALANCED/DEEP)</p>
 * @method void setDetectMode(string $DetectMode) Set <p>Detection mode (English enum: PRECISE/BALANCED/DEEP)</p>
 * @method string getInstanceId() Obtain <p>Instance ID.</p>
 * @method void setInstanceId(string $InstanceId) Set <p>Instance ID.</p>
 * @method string getQuuid() Obtain <p>Host UUID</p>
 * @method void setQuuid(string $Quuid) Set <p>Host UUID</p>
 * @method integer getEventCount() Obtain <p>Number of aggregated events</p>
 * @method void setEventCount(integer $EventCount) Set <p>Number of aggregated events</p>
 * @method integer getIsProVersion() Obtain <p>Whether it is the paid edition</p>
 * @method void setIsProVersion(integer $IsProVersion) Set <p>Whether it is the paid edition</p>
 * @method string getAlertSource() Obtain <p>Alert source (English enum: HOST/CONTAINER/K8S/CSIP)</p>
 * @method void setAlertSource(string $AlertSource) Set <p>Alert source (English enum: HOST/CONTAINER/K8S/CSIP)</p>
 * @method string getImageId() Obtain <p>Container image ID (reserved field, always an empty string)</p>
 * @method void setImageId(string $ImageId) Set <p>Container image ID (reserved field, always an empty string)</p>
 * @method string getContainerId() Obtain <p>Container ID (reserved field, always an empty string)</p>
 * @method void setContainerId(string $ContainerId) Set <p>Container ID (reserved field, always an empty string)</p>
 * @method string getClusterId() Obtain <p>Cluster ID (reserved field, always an empty string)</p>
 * @method void setClusterId(string $ClusterId) Set <p>Cluster ID (reserved field, always an empty string)</p>
 * @method string getFirstDetectTime() Obtain <p>First discovery time</p>
 * @method void setFirstDetectTime(string $FirstDetectTime) Set <p>First discovery time</p>
 * @method string getLatestDetectTime() Obtain <p>Latest discovery time</p>
 * @method void setLatestDetectTime(string $LatestDetectTime) Set <p>Latest discovery time</p>
 * @method string getRuleName() Obtain <p>Rule name (rule enrichment)</p>
 * @method void setRuleName(string $RuleName) Set <p>Rule name (rule enrichment)</p>
 * @method string getContentType() Obtain <p>Content type: md5/cmdline/dns/ip_inbound/ip_outbound/custom_file/process_network</p>
 * @method void setContentType(string $ContentType) Set <p>Content type: md5/cmdline/dns/ip_inbound/ip_outbound/custom_file/process_network</p>
 * @method string getInstanceName() Obtain <p>Instance name (asset enrichment)</p>
 * @method void setInstanceName(string $InstanceName) Set <p>Instance name (asset enrichment)</p>
 * @method string getPublicIp() Obtain <p>Public IP (asset enrichment)</p>
 * @method void setPublicIp(string $PublicIp) Set <p>Public IP (asset enrichment)</p>
 * @method string getPrivateIp() Obtain <p>Private IP (asset enrichment)</p>
 * @method void setPrivateIp(string $PrivateIp) Set <p>Private IP (asset enrichment)</p>
 * @method string getContent() Obtain <p>Alert details JSON string (parsed by the frontend through JSON.parse; empty value is &quot;{}&quot;)</p>
 * @method void setContent(string $Content) Set <p>Alert details JSON string (parsed by the frontend through JSON.parse; empty value is &quot;{}&quot;)</p>
 * @method string getAlertName() Obtain <p>Alert name (Chinese and English names of the subtype)</p>
 * @method void setAlertName(string $AlertName) Set <p>Alert name (Chinese and English names of the subtype)</p>
 * @method array getCSIPTags() Obtain <p>Security Center tag</p>
 * @method void setCSIPTags(array $CSIPTags) Set <p>Security Center tag</p>
 * @method string getHarmDesc() Obtain <p>Hazard description (unified field that merges the original independent fields of each subtype)</p>
 * @method void setHarmDesc(string $HarmDesc) Set <p>Hazard description (unified field that merges the original independent fields of each subtype)</p>
 * @method string getSuggestScheme() Obtain <p>Repair suggestion (unified field)</p>
 * @method void setSuggestScheme(string $SuggestScheme) Set <p>Repair suggestion (unified field)</p>
 * @method string getHarmDescSource() Obtain <p>Data source: vuldb/vdc/intel/default</p>
 * @method void setHarmDescSource(string $HarmDescSource) Set <p>Data source: vuldb/vdc/intel/default</p>
 * @method array getThreatTags() Obtain <p>Unified threat intelligence tag (routes to different intelligence sources by subtype)</p>
 * @method void setThreatTags(array $ThreatTags) Set <p>Unified threat intelligence tag (routes to different intelligence sources by subtype)</p>
 * @method string getBashCmdDecoded() Obtain <p>Base64-decoded command (unique to the high-risk command subtype)</p>
 * @method void setBashCmdDecoded(string $BashCmdDecoded) Set <p>Base64-decoded command (unique to the high-risk command subtype)</p>
 * @method string getNetVulName() Obtain <p>Vulnerability name (unique to the network attack subtype)</p>
 * @method void setNetVulName(string $NetVulName) Set <p>Vulnerability name (unique to the network attack subtype)</p>
 * @method string getNetCVEId() Obtain <p>CVE number (unique to the network attack subtype)</p>
 * @method void setNetCVEId(string $NetCVEId) Set <p>CVE number (unique to the network attack subtype)</p>
 * @method string getNetAbnormalAction() Obtain <p>Abnormal behavior (unique to the network attack subtype)</p>
 * @method void setNetAbnormalAction(string $NetAbnormalAction) Set <p>Abnormal behavior (unique to the network attack subtype)</p>
 * @method IPIntelInfo getIPIntel() Obtain <p>IP intelligence information (not returned if empty)</p>
 * @method void setIPIntel(IPIntelInfo $IPIntel) Set <p>IP intelligence information (not returned if empty)</p>
 * @method string getMultiBehaviorDetectionMode() Obtain <p>Multi-behavior attack rule type classification: sequence/threshold/command</p>
 * @method void setMultiBehaviorDetectionMode(string $MultiBehaviorDetectionMode) Set <p>Multi-behavior attack rule type classification: sequence/threshold/command</p>
 * @method string getSourceDesc() Obtain <p>Alert source description (derived by subtype, describing which engine/rule detected the alert)</p>
 * @method void setSourceDesc(string $SourceDesc) Set <p>Alert source description (derived by subtype, describing which engine/rule detected the alert)</p>
 * @method string getModifyTime() Obtain <p>Processing time parameter format: 2026-05-26 19:45:48</p>
 * @method void setModifyTime(string $ModifyTime) Set <p>Processing time parameter format: 2026-05-26 19:45:48</p>
 * @method string getIntelSource() Obtain <p>Source of the intelligence enrichment result (indicates whether external intelligence was successfully matched for this detail). Valid values: &quot;VDC&quot; / &quot;IPAnalysis&quot; / &quot;BreakingTI&quot; / empty string</p>
 * @method void setIntelSource(string $IntelSource) Set <p>Source of the intelligence enrichment result (indicates whether external intelligence was successfully matched for this detail). Valid values: &quot;VDC&quot; / &quot;IPAnalysis&quot; / &quot;BreakingTI&quot; / empty string</p>
 * @method string getVerdict() Obtain <p>Comprehensive analysis. Valid values: Malicious/Safe/Unknown</p>
 * @method void setVerdict(string $Verdict) Set <p>Comprehensive analysis. Valid values: Malicious/Safe/Unknown</p>
 * @method string getVerdictBasis() Obtain <p>Analysis basis</p>
 * @method void setVerdictBasis(string $VerdictBasis) Set <p>Analysis basis</p>
 * @method string getVirusName() Obtain <p>Virus name</p>
 * @method void setVirusName(string $VirusName) Set <p>Virus name</p>
 * @method string getVirusFamily() Obtain <p>Virus family</p>
 * @method void setVirusFamily(string $VirusFamily) Set <p>Virus family</p>
 * @method string getNetResponsePayload() Obtain <p>NetResponsePayload response packet (Base64-encoded string)</p>
 * @method void setNetResponsePayload(string $NetResponsePayload) Set <p>NetResponsePayload response packet (Base64-encoded string)</p>
 * @method string getNetSvcPs() Obtain <p>Service process information (Base64-encoded JSON string)</p>
 * @method void setNetSvcPs(string $NetSvcPs) Set <p>Service process information (Base64-encoded JSON string)</p>
 * @method string getContainerName() Obtain <p>Container name</p>
 * @method void setContainerName(string $ContainerName) Set <p>Container name</p>
 * @method string getImageName() Obtain <p>Container image name</p>
 * @method void setImageName(string $ImageName) Set <p>Container image name</p>
 * @method string getClusterName() Obtain <p>Cluster name.</p>
 * @method void setClusterName(string $ClusterName) Set <p>Cluster name.</p>
 * @method string getRunStatus() Obtain <p>Container running status (raw enum values: RUNNING/PAUSED/STOPPED..., mapped by the frontend)</p><p>Enum values:</p><ul><li>RUNNING: Running</li><li>PAUSED: Paused</li><li>STOPPED: Stopped</li><li>CREATED: Created</li><li>DESTROYED: Destroyed</li><li>RESTARTING: Restarting</li><li>REMOVING: Migrating</li><li>DEAD: DEAD</li><li>UNKNOWN: Unknown</li></ul>
 * @method void setRunStatus(string $RunStatus) Set <p>Container running status (raw enum values: RUNNING/PAUSED/STOPPED..., mapped by the frontend)</p><p>Enum values:</p><ul><li>RUNNING: Running</li><li>PAUSED: Paused</li><li>STOPPED: Stopped</li><li>CREATED: Created</li><li>DESTROYED: Destroyed</li><li>RESTARTING: Restarting</li><li>REMOVING: Migrating</li><li>DEAD: DEAD</li><li>UNKNOWN: Unknown</li></ul>
 * @method string getPodName() Obtain <p>POD name</p>
 * @method void setPodName(string $PodName) Set <p>POD name</p>
 * @method string getPodIp() Obtain <p>POD IP</p>
 * @method void setPodIp(string $PodIp) Set <p>POD IP</p>
 * @method string getNamespace() Obtain <p>Namespace.</p>
 * @method void setNamespace(string $Namespace) Set <p>Namespace.</p>
 * @method string getPodWorkloadType() Obtain <p>POD workload type</p>
 * @method void setPodWorkloadType(string $PodWorkloadType) Set <p>POD workload type</p>
 * @method string getClusterCaMD5() Obtain <p>md5 of the cluster ca certificate</p>
 * @method void setClusterCaMD5(string $ClusterCaMD5) Set <p>md5 of the cluster ca certificate</p>
 * @method string getPodUniqueId() Obtain <p>Unique POD id</p>
 * @method void setPodUniqueId(string $PodUniqueId) Set <p>Unique POD id</p>
 * @method string getRaspAttackType() Obtain <p>Name of the application vulnerability/attack type</p>
 * @method void setRaspAttackType(string $RaspAttackType) Set <p>Name of the application vulnerability/attack type</p>
 * @method string getMemshellTypeName() Obtain <p>Display name of the Java memory shell type. Returned only for MEMORY_SHELL_SCAN.</p>
 * @method void setMemshellTypeName(string $MemshellTypeName) Set <p>Display name of the Java memory shell type. Returned only for MEMORY_SHELL_SCAN.</p>
 */
class EdrAlertDetail extends AbstractModel
{
    /**
     * @var integer <p>Primary key ID</p>
     */
    public $Id;

    /**
     * @var integer <p>Tenant ID</p>
     */
    public $AppId;

    /**
     * @var string <p>Unique alert ID</p>
     */
    public $AlertId;

    /**
     * @var string <p>Alert category (English enum: VIRUS_TROJAN/ABNORMAL_LOGIN/HOST_BEHAVIOR/NETWORK_BEHAVIOR/LINK_ENGINE)</p>
     */
    public $AlertCategory;

    /**
     * @var string <p>Alert subtype (English enum: MALWARE_FILE/MALWARE_PROCESS/RISK_LOGIN/BRUTE_FORCE/DNS/BASH/PRIV_ESCALATION/REVERSE_SHELL/NET_ATTACK/VUL_DEFENCE/MEMORY_SHELL_INJECT/MEMORY_SHELL_SCAN/MULTI_BEHAVIOR_ATTACK/ABNORMAL_K8S_API_REQUEST)</p><p>Enum values:</p><ul><li>MALWARE_FILE: Malicious file</li><li>MALWARE_PROCESS: Malicious process</li><li>RISK_LOGIN: Abnormal login</li><li>BRUTE_FORCE: Password cracking</li><li>MALICIOUS_REQUEST: Malicious request</li><li>HIGH_RISK_COMMAND: High-risk command</li><li>PRIVILEGE_ESCALATION: Local privilege escalation</li><li>REVERSE_SHELL: Reverse shell</li><li>NETWORK_ATTACK: Network attack</li><li>VUL_DEFENSE: Vulnerability defense</li><li>MEMORY_SHELL_INJECT: Memory shell injection</li><li>MEMORY_SHELL_SCAN: Memory shell scan</li><li>MULTI_BEHAVIOR_ATTACK: Multi-behavior attack</li><li>ABNORMAL_K8S_API_REQUEST: Abnormal K8s API request</li></ul>
     */
    public $AlertSubType;

    /**
     * @var string <p>Associated rule ID</p>
     */
    public $RuleId;

    /**
     * @var integer <p>Rule type: 0 - system rule, 1 - user-defined</p>
     */
    public $RuleType;

    /**
     * @var string <p>Alert severity (English enum: CRITICAL/HIGH/MEDIUM/LOW/INFO)</p>
     */
    public $Level;

    /**
     * @var string <p>Processing status (English enum: PENDING/PROCESSED/WHITELISTED/ISOLATED/CLEANED/IGNORED/ISOLATING/RESTORING/BLOCKED/DELETED)</p>
     */
    public $Status;

    /**
     * @var string <p>ATT&amp;CK attack phase</p>
     */
    public $AttackStage;

    /**
     * @var string <p>Detection mode (English enum: PRECISE/BALANCED/DEEP)</p>
     */
    public $DetectMode;

    /**
     * @var string <p>Instance ID.</p>
     */
    public $InstanceId;

    /**
     * @var string <p>Host UUID</p>
     */
    public $Quuid;

    /**
     * @var integer <p>Number of aggregated events</p>
     */
    public $EventCount;

    /**
     * @var integer <p>Whether it is the paid edition</p>
     */
    public $IsProVersion;

    /**
     * @var string <p>Alert source (English enum: HOST/CONTAINER/K8S/CSIP)</p>
     */
    public $AlertSource;

    /**
     * @var string <p>Container image ID (reserved field, always an empty string)</p>
     */
    public $ImageId;

    /**
     * @var string <p>Container ID (reserved field, always an empty string)</p>
     */
    public $ContainerId;

    /**
     * @var string <p>Cluster ID (reserved field, always an empty string)</p>
     */
    public $ClusterId;

    /**
     * @var string <p>First discovery time</p>
     */
    public $FirstDetectTime;

    /**
     * @var string <p>Latest discovery time</p>
     */
    public $LatestDetectTime;

    /**
     * @var string <p>Rule name (rule enrichment)</p>
     */
    public $RuleName;

    /**
     * @var string <p>Content type: md5/cmdline/dns/ip_inbound/ip_outbound/custom_file/process_network</p>
     */
    public $ContentType;

    /**
     * @var string <p>Instance name (asset enrichment)</p>
     */
    public $InstanceName;

    /**
     * @var string <p>Public IP (asset enrichment)</p>
     */
    public $PublicIp;

    /**
     * @var string <p>Private IP (asset enrichment)</p>
     */
    public $PrivateIp;

    /**
     * @var string <p>Alert details JSON string (parsed by the frontend through JSON.parse; empty value is &quot;{}&quot;)</p>
     */
    public $Content;

    /**
     * @var string <p>Alert name (Chinese and English names of the subtype)</p>
     */
    public $AlertName;

    /**
     * @var array <p>Security Center tag</p>
     */
    public $CSIPTags;

    /**
     * @var string <p>Hazard description (unified field that merges the original independent fields of each subtype)</p>
     */
    public $HarmDesc;

    /**
     * @var string <p>Repair suggestion (unified field)</p>
     */
    public $SuggestScheme;

    /**
     * @var string <p>Data source: vuldb/vdc/intel/default</p>
     */
    public $HarmDescSource;

    /**
     * @var array <p>Unified threat intelligence tag (routes to different intelligence sources by subtype)</p>
     */
    public $ThreatTags;

    /**
     * @var string <p>Base64-decoded command (unique to the high-risk command subtype)</p>
     */
    public $BashCmdDecoded;

    /**
     * @var string <p>Vulnerability name (unique to the network attack subtype)</p>
     */
    public $NetVulName;

    /**
     * @var string <p>CVE number (unique to the network attack subtype)</p>
     */
    public $NetCVEId;

    /**
     * @var string <p>Abnormal behavior (unique to the network attack subtype)</p>
     */
    public $NetAbnormalAction;

    /**
     * @var IPIntelInfo <p>IP intelligence information (not returned if empty)</p>
     */
    public $IPIntel;

    /**
     * @var string <p>Multi-behavior attack rule type classification: sequence/threshold/command</p>
     */
    public $MultiBehaviorDetectionMode;

    /**
     * @var string <p>Alert source description (derived by subtype, describing which engine/rule detected the alert)</p>
     */
    public $SourceDesc;

    /**
     * @var string <p>Processing time parameter format: 2026-05-26 19:45:48</p>
     */
    public $ModifyTime;

    /**
     * @var string <p>Source of the intelligence enrichment result (indicates whether external intelligence was successfully matched for this detail). Valid values: &quot;VDC&quot; / &quot;IPAnalysis&quot; / &quot;BreakingTI&quot; / empty string</p>
     */
    public $IntelSource;

    /**
     * @var string <p>Comprehensive analysis. Valid values: Malicious/Safe/Unknown</p>
     */
    public $Verdict;

    /**
     * @var string <p>Analysis basis</p>
     */
    public $VerdictBasis;

    /**
     * @var string <p>Virus name</p>
     */
    public $VirusName;

    /**
     * @var string <p>Virus family</p>
     */
    public $VirusFamily;

    /**
     * @var string <p>NetResponsePayload response packet (Base64-encoded string)</p>
     */
    public $NetResponsePayload;

    /**
     * @var string <p>Service process information (Base64-encoded JSON string)</p>
     */
    public $NetSvcPs;

    /**
     * @var string <p>Container name</p>
     */
    public $ContainerName;

    /**
     * @var string <p>Container image name</p>
     */
    public $ImageName;

    /**
     * @var string <p>Cluster name.</p>
     */
    public $ClusterName;

    /**
     * @var string <p>Container running status (raw enum values: RUNNING/PAUSED/STOPPED..., mapped by the frontend)</p><p>Enum values:</p><ul><li>RUNNING: Running</li><li>PAUSED: Paused</li><li>STOPPED: Stopped</li><li>CREATED: Created</li><li>DESTROYED: Destroyed</li><li>RESTARTING: Restarting</li><li>REMOVING: Migrating</li><li>DEAD: DEAD</li><li>UNKNOWN: Unknown</li></ul>
     */
    public $RunStatus;

    /**
     * @var string <p>POD name</p>
     */
    public $PodName;

    /**
     * @var string <p>POD IP</p>
     */
    public $PodIp;

    /**
     * @var string <p>Namespace.</p>
     */
    public $Namespace;

    /**
     * @var string <p>POD workload type</p>
     */
    public $PodWorkloadType;

    /**
     * @var string <p>md5 of the cluster ca certificate</p>
     */
    public $ClusterCaMD5;

    /**
     * @var string <p>Unique POD id</p>
     */
    public $PodUniqueId;

    /**
     * @var string <p>Name of the application vulnerability/attack type</p>
     */
    public $RaspAttackType;

    /**
     * @var string <p>Display name of the Java memory shell type. Returned only for MEMORY_SHELL_SCAN.</p>
     */
    public $MemshellTypeName;

    /**
     * @param integer $Id <p>Primary key ID</p>
     * @param integer $AppId <p>Tenant ID</p>
     * @param string $AlertId <p>Unique alert ID</p>
     * @param string $AlertCategory <p>Alert category (English enum: VIRUS_TROJAN/ABNORMAL_LOGIN/HOST_BEHAVIOR/NETWORK_BEHAVIOR/LINK_ENGINE)</p>
     * @param string $AlertSubType <p>Alert subtype (English enum: MALWARE_FILE/MALWARE_PROCESS/RISK_LOGIN/BRUTE_FORCE/DNS/BASH/PRIV_ESCALATION/REVERSE_SHELL/NET_ATTACK/VUL_DEFENCE/MEMORY_SHELL_INJECT/MEMORY_SHELL_SCAN/MULTI_BEHAVIOR_ATTACK/ABNORMAL_K8S_API_REQUEST)</p><p>Enum values:</p><ul><li>MALWARE_FILE: Malicious file</li><li>MALWARE_PROCESS: Malicious process</li><li>RISK_LOGIN: Abnormal login</li><li>BRUTE_FORCE: Password cracking</li><li>MALICIOUS_REQUEST: Malicious request</li><li>HIGH_RISK_COMMAND: High-risk command</li><li>PRIVILEGE_ESCALATION: Local privilege escalation</li><li>REVERSE_SHELL: Reverse shell</li><li>NETWORK_ATTACK: Network attack</li><li>VUL_DEFENSE: Vulnerability defense</li><li>MEMORY_SHELL_INJECT: Memory shell injection</li><li>MEMORY_SHELL_SCAN: Memory shell scan</li><li>MULTI_BEHAVIOR_ATTACK: Multi-behavior attack</li><li>ABNORMAL_K8S_API_REQUEST: Abnormal K8s API request</li></ul>
     * @param string $RuleId <p>Associated rule ID</p>
     * @param integer $RuleType <p>Rule type: 0 - system rule, 1 - user-defined</p>
     * @param string $Level <p>Alert severity (English enum: CRITICAL/HIGH/MEDIUM/LOW/INFO)</p>
     * @param string $Status <p>Processing status (English enum: PENDING/PROCESSED/WHITELISTED/ISOLATED/CLEANED/IGNORED/ISOLATING/RESTORING/BLOCKED/DELETED)</p>
     * @param string $AttackStage <p>ATT&amp;CK attack phase</p>
     * @param string $DetectMode <p>Detection mode (English enum: PRECISE/BALANCED/DEEP)</p>
     * @param string $InstanceId <p>Instance ID.</p>
     * @param string $Quuid <p>Host UUID</p>
     * @param integer $EventCount <p>Number of aggregated events</p>
     * @param integer $IsProVersion <p>Whether it is the paid edition</p>
     * @param string $AlertSource <p>Alert source (English enum: HOST/CONTAINER/K8S/CSIP)</p>
     * @param string $ImageId <p>Container image ID (reserved field, always an empty string)</p>
     * @param string $ContainerId <p>Container ID (reserved field, always an empty string)</p>
     * @param string $ClusterId <p>Cluster ID (reserved field, always an empty string)</p>
     * @param string $FirstDetectTime <p>First discovery time</p>
     * @param string $LatestDetectTime <p>Latest discovery time</p>
     * @param string $RuleName <p>Rule name (rule enrichment)</p>
     * @param string $ContentType <p>Content type: md5/cmdline/dns/ip_inbound/ip_outbound/custom_file/process_network</p>
     * @param string $InstanceName <p>Instance name (asset enrichment)</p>
     * @param string $PublicIp <p>Public IP (asset enrichment)</p>
     * @param string $PrivateIp <p>Private IP (asset enrichment)</p>
     * @param string $Content <p>Alert details JSON string (parsed by the frontend through JSON.parse; empty value is &quot;{}&quot;)</p>
     * @param string $AlertName <p>Alert name (Chinese and English names of the subtype)</p>
     * @param array $CSIPTags <p>Security Center tag</p>
     * @param string $HarmDesc <p>Hazard description (unified field that merges the original independent fields of each subtype)</p>
     * @param string $SuggestScheme <p>Repair suggestion (unified field)</p>
     * @param string $HarmDescSource <p>Data source: vuldb/vdc/intel/default</p>
     * @param array $ThreatTags <p>Unified threat intelligence tag (routes to different intelligence sources by subtype)</p>
     * @param string $BashCmdDecoded <p>Base64-decoded command (unique to the high-risk command subtype)</p>
     * @param string $NetVulName <p>Vulnerability name (unique to the network attack subtype)</p>
     * @param string $NetCVEId <p>CVE number (unique to the network attack subtype)</p>
     * @param string $NetAbnormalAction <p>Abnormal behavior (unique to the network attack subtype)</p>
     * @param IPIntelInfo $IPIntel <p>IP intelligence information (not returned if empty)</p>
     * @param string $MultiBehaviorDetectionMode <p>Multi-behavior attack rule type classification: sequence/threshold/command</p>
     * @param string $SourceDesc <p>Alert source description (derived by subtype, describing which engine/rule detected the alert)</p>
     * @param string $ModifyTime <p>Processing time parameter format: 2026-05-26 19:45:48</p>
     * @param string $IntelSource <p>Source of the intelligence enrichment result (indicates whether external intelligence was successfully matched for this detail). Valid values: &quot;VDC&quot; / &quot;IPAnalysis&quot; / &quot;BreakingTI&quot; / empty string</p>
     * @param string $Verdict <p>Comprehensive analysis. Valid values: Malicious/Safe/Unknown</p>
     * @param string $VerdictBasis <p>Analysis basis</p>
     * @param string $VirusName <p>Virus name</p>
     * @param string $VirusFamily <p>Virus family</p>
     * @param string $NetResponsePayload <p>NetResponsePayload response packet (Base64-encoded string)</p>
     * @param string $NetSvcPs <p>Service process information (Base64-encoded JSON string)</p>
     * @param string $ContainerName <p>Container name</p>
     * @param string $ImageName <p>Container image name</p>
     * @param string $ClusterName <p>Cluster name.</p>
     * @param string $RunStatus <p>Container running status (raw enum values: RUNNING/PAUSED/STOPPED..., mapped by the frontend)</p><p>Enum values:</p><ul><li>RUNNING: Running</li><li>PAUSED: Paused</li><li>STOPPED: Stopped</li><li>CREATED: Created</li><li>DESTROYED: Destroyed</li><li>RESTARTING: Restarting</li><li>REMOVING: Migrating</li><li>DEAD: DEAD</li><li>UNKNOWN: Unknown</li></ul>
     * @param string $PodName <p>POD name</p>
     * @param string $PodIp <p>POD IP</p>
     * @param string $Namespace <p>Namespace.</p>
     * @param string $PodWorkloadType <p>POD workload type</p>
     * @param string $ClusterCaMD5 <p>md5 of the cluster ca certificate</p>
     * @param string $PodUniqueId <p>Unique POD id</p>
     * @param string $RaspAttackType <p>Name of the application vulnerability/attack type</p>
     * @param string $MemshellTypeName <p>Display name of the Java memory shell type. Returned only for MEMORY_SHELL_SCAN.</p>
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

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("AlertId",$param) and $param["AlertId"] !== null) {
            $this->AlertId = $param["AlertId"];
        }

        if (array_key_exists("AlertCategory",$param) and $param["AlertCategory"] !== null) {
            $this->AlertCategory = $param["AlertCategory"];
        }

        if (array_key_exists("AlertSubType",$param) and $param["AlertSubType"] !== null) {
            $this->AlertSubType = $param["AlertSubType"];
        }

        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("RuleType",$param) and $param["RuleType"] !== null) {
            $this->RuleType = $param["RuleType"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("AttackStage",$param) and $param["AttackStage"] !== null) {
            $this->AttackStage = $param["AttackStage"];
        }

        if (array_key_exists("DetectMode",$param) and $param["DetectMode"] !== null) {
            $this->DetectMode = $param["DetectMode"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Quuid",$param) and $param["Quuid"] !== null) {
            $this->Quuid = $param["Quuid"];
        }

        if (array_key_exists("EventCount",$param) and $param["EventCount"] !== null) {
            $this->EventCount = $param["EventCount"];
        }

        if (array_key_exists("IsProVersion",$param) and $param["IsProVersion"] !== null) {
            $this->IsProVersion = $param["IsProVersion"];
        }

        if (array_key_exists("AlertSource",$param) and $param["AlertSource"] !== null) {
            $this->AlertSource = $param["AlertSource"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("ContainerId",$param) and $param["ContainerId"] !== null) {
            $this->ContainerId = $param["ContainerId"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("FirstDetectTime",$param) and $param["FirstDetectTime"] !== null) {
            $this->FirstDetectTime = $param["FirstDetectTime"];
        }

        if (array_key_exists("LatestDetectTime",$param) and $param["LatestDetectTime"] !== null) {
            $this->LatestDetectTime = $param["LatestDetectTime"];
        }

        if (array_key_exists("RuleName",$param) and $param["RuleName"] !== null) {
            $this->RuleName = $param["RuleName"];
        }

        if (array_key_exists("ContentType",$param) and $param["ContentType"] !== null) {
            $this->ContentType = $param["ContentType"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("PublicIp",$param) and $param["PublicIp"] !== null) {
            $this->PublicIp = $param["PublicIp"];
        }

        if (array_key_exists("PrivateIp",$param) and $param["PrivateIp"] !== null) {
            $this->PrivateIp = $param["PrivateIp"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("AlertName",$param) and $param["AlertName"] !== null) {
            $this->AlertName = $param["AlertName"];
        }

        if (array_key_exists("CSIPTags",$param) and $param["CSIPTags"] !== null) {
            $this->CSIPTags = [];
            foreach ($param["CSIPTags"] as $key => $value){
                $obj = new CSIPTag();
                $obj->deserialize($value);
                array_push($this->CSIPTags, $obj);
            }
        }

        if (array_key_exists("HarmDesc",$param) and $param["HarmDesc"] !== null) {
            $this->HarmDesc = $param["HarmDesc"];
        }

        if (array_key_exists("SuggestScheme",$param) and $param["SuggestScheme"] !== null) {
            $this->SuggestScheme = $param["SuggestScheme"];
        }

        if (array_key_exists("HarmDescSource",$param) and $param["HarmDescSource"] !== null) {
            $this->HarmDescSource = $param["HarmDescSource"];
        }

        if (array_key_exists("ThreatTags",$param) and $param["ThreatTags"] !== null) {
            $this->ThreatTags = $param["ThreatTags"];
        }

        if (array_key_exists("BashCmdDecoded",$param) and $param["BashCmdDecoded"] !== null) {
            $this->BashCmdDecoded = $param["BashCmdDecoded"];
        }

        if (array_key_exists("NetVulName",$param) and $param["NetVulName"] !== null) {
            $this->NetVulName = $param["NetVulName"];
        }

        if (array_key_exists("NetCVEId",$param) and $param["NetCVEId"] !== null) {
            $this->NetCVEId = $param["NetCVEId"];
        }

        if (array_key_exists("NetAbnormalAction",$param) and $param["NetAbnormalAction"] !== null) {
            $this->NetAbnormalAction = $param["NetAbnormalAction"];
        }

        if (array_key_exists("IPIntel",$param) and $param["IPIntel"] !== null) {
            $this->IPIntel = new IPIntelInfo();
            $this->IPIntel->deserialize($param["IPIntel"]);
        }

        if (array_key_exists("MultiBehaviorDetectionMode",$param) and $param["MultiBehaviorDetectionMode"] !== null) {
            $this->MultiBehaviorDetectionMode = $param["MultiBehaviorDetectionMode"];
        }

        if (array_key_exists("SourceDesc",$param) and $param["SourceDesc"] !== null) {
            $this->SourceDesc = $param["SourceDesc"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("IntelSource",$param) and $param["IntelSource"] !== null) {
            $this->IntelSource = $param["IntelSource"];
        }

        if (array_key_exists("Verdict",$param) and $param["Verdict"] !== null) {
            $this->Verdict = $param["Verdict"];
        }

        if (array_key_exists("VerdictBasis",$param) and $param["VerdictBasis"] !== null) {
            $this->VerdictBasis = $param["VerdictBasis"];
        }

        if (array_key_exists("VirusName",$param) and $param["VirusName"] !== null) {
            $this->VirusName = $param["VirusName"];
        }

        if (array_key_exists("VirusFamily",$param) and $param["VirusFamily"] !== null) {
            $this->VirusFamily = $param["VirusFamily"];
        }

        if (array_key_exists("NetResponsePayload",$param) and $param["NetResponsePayload"] !== null) {
            $this->NetResponsePayload = $param["NetResponsePayload"];
        }

        if (array_key_exists("NetSvcPs",$param) and $param["NetSvcPs"] !== null) {
            $this->NetSvcPs = $param["NetSvcPs"];
        }

        if (array_key_exists("ContainerName",$param) and $param["ContainerName"] !== null) {
            $this->ContainerName = $param["ContainerName"];
        }

        if (array_key_exists("ImageName",$param) and $param["ImageName"] !== null) {
            $this->ImageName = $param["ImageName"];
        }

        if (array_key_exists("ClusterName",$param) and $param["ClusterName"] !== null) {
            $this->ClusterName = $param["ClusterName"];
        }

        if (array_key_exists("RunStatus",$param) and $param["RunStatus"] !== null) {
            $this->RunStatus = $param["RunStatus"];
        }

        if (array_key_exists("PodName",$param) and $param["PodName"] !== null) {
            $this->PodName = $param["PodName"];
        }

        if (array_key_exists("PodIp",$param) and $param["PodIp"] !== null) {
            $this->PodIp = $param["PodIp"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("PodWorkloadType",$param) and $param["PodWorkloadType"] !== null) {
            $this->PodWorkloadType = $param["PodWorkloadType"];
        }

        if (array_key_exists("ClusterCaMD5",$param) and $param["ClusterCaMD5"] !== null) {
            $this->ClusterCaMD5 = $param["ClusterCaMD5"];
        }

        if (array_key_exists("PodUniqueId",$param) and $param["PodUniqueId"] !== null) {
            $this->PodUniqueId = $param["PodUniqueId"];
        }

        if (array_key_exists("RaspAttackType",$param) and $param["RaspAttackType"] !== null) {
            $this->RaspAttackType = $param["RaspAttackType"];
        }

        if (array_key_exists("MemshellTypeName",$param) and $param["MemshellTypeName"] !== null) {
            $this->MemshellTypeName = $param["MemshellTypeName"];
        }
    }
}
