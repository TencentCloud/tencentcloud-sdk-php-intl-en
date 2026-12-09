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
 * Host asset fingerprint - Account
 *
 * @method integer getFirstTime() Obtain <p>First collection time (Unix timestamp).</p>
 * @method void setFirstTime(integer $FirstTime) Set <p>First collection time (Unix timestamp).</p>
 * @method string getGid() Obtain <p>GID</p>
 * @method void setGid(string $Gid) Set <p>GID</p>
 * @method string getHomePath() Obtain <p>Home Directory</p>
 * @method void setHomePath(string $HomePath) Set <p>Home Directory</p>
 * @method integer getIsDomain() Obtain <p>Whether it is a domain account</p>
 * @method void setIsDomain(integer $IsDomain) Set <p>Whether it is a domain account</p>
 * @method integer getIsNew() Obtain <p>Whether to add</p>
 * @method void setIsNew(integer $IsNew) Set <p>Whether to add</p>
 * @method integer getIsRoot() Obtain <p>Whether it is root</p>
 * @method void setIsRoot(integer $IsRoot) Set <p>Whether it is root</p>
 * @method integer getIsSshLogin() Obtain <p>Whether SSH remote login is allowed</p>
 * @method void setIsSshLogin(integer $IsSshLogin) Set <p>Whether SSH remote login is allowed</p>
 * @method integer getIsSudo() Obtain <p>Whether there is sudo permission.</p>
 * @method void setIsSudo(integer $IsSudo) Set <p>Whether there is sudo permission.</p>
 * @method integer getLastLoginTime() Obtain <p>Latest login time (Unix timestamp).</p>
 * @method void setLastLoginTime(integer $LastLoginTime) Set <p>Latest login time (Unix timestamp).</p>
 * @method string getLoginType() Obtain <p>Login method.</p>
 * @method void setLoginType(string $LoginType) Set <p>Login method.</p>
 * @method MachineBaseInfo getMachineInfo() Obtain <p>Host basic information</p>
 * @method void setMachineInfo(MachineBaseInfo $MachineInfo) Set <p>Host basic information</p>
 * @method string getName() Obtain <p>Name.</p>
 * @method void setName(string $Name) Set <p>Name.</p>
 * @method string getPasswordChangeTime() Obtain <p>Password modification time.</p>
 * @method void setPasswordChangeTime(string $PasswordChangeTime) Set <p>Password modification time.</p>
 * @method string getPasswordDueTime() Obtain <p>Password expiration time.</p>
 * @method void setPasswordDueTime(string $PasswordDueTime) Set <p>Password expiration time.</p>
 * @method integer getPasswordLockDays() Obtain <p>Password lockout time (days).</p>
 * @method void setPasswordLockDays(integer $PasswordLockDays) Set <p>Password lockout time (days).</p>
 * @method integer getPasswordStatus() Obtain <p>Password status</p>
 * @method void setPasswordStatus(integer $PasswordStatus) Set <p>Password status</p>
 * @method string getShell() Obtain <p>Default shell path</p>
 * @method void setShell(string $Shell) Set <p>Default shell path</p>
 * @method integer getShellLoginStatus() Obtain <p>shell logon capability</p>
 * @method void setShellLoginStatus(integer $ShellLoginStatus) Set <p>shell logon capability</p>
 * @method string getStatus() Obtain <p>Status.</p>
 * @method void setStatus(string $Status) Set <p>Status.</p>
 * @method string getUid() Obtain <p>UID</p>
 * @method void setUid(string $Uid) Set <p>UID</p>
 * @method integer getUpdateTime() Obtain <p>Data update time (Unix timestamp).</p>
 * @method void setUpdateTime(integer $UpdateTime) Set <p>Data update time (Unix timestamp).</p>
 * @method integer getUserType() Obtain <p>Account type. Value: 0: visitor; 1: standard; 2: admin.</p>
 * @method void setUserType(integer $UserType) Set <p>Account type. Value: 0: visitor; 1: standard; 2: admin.</p>
 */
class MachineUser extends AbstractModel
{
    /**
     * @var integer <p>First collection time (Unix timestamp).</p>
     */
    public $FirstTime;

    /**
     * @var string <p>GID</p>
     */
    public $Gid;

    /**
     * @var string <p>Home Directory</p>
     */
    public $HomePath;

    /**
     * @var integer <p>Whether it is a domain account</p>
     */
    public $IsDomain;

    /**
     * @var integer <p>Whether to add</p>
     */
    public $IsNew;

    /**
     * @var integer <p>Whether it is root</p>
     */
    public $IsRoot;

    /**
     * @var integer <p>Whether SSH remote login is allowed</p>
     */
    public $IsSshLogin;

    /**
     * @var integer <p>Whether there is sudo permission.</p>
     */
    public $IsSudo;

    /**
     * @var integer <p>Latest login time (Unix timestamp).</p>
     */
    public $LastLoginTime;

    /**
     * @var string <p>Login method.</p>
     */
    public $LoginType;

    /**
     * @var MachineBaseInfo <p>Host basic information</p>
     */
    public $MachineInfo;

    /**
     * @var string <p>Name.</p>
     */
    public $Name;

    /**
     * @var string <p>Password modification time.</p>
     */
    public $PasswordChangeTime;

    /**
     * @var string <p>Password expiration time.</p>
     */
    public $PasswordDueTime;

    /**
     * @var integer <p>Password lockout time (days).</p>
     */
    public $PasswordLockDays;

    /**
     * @var integer <p>Password status</p>
     */
    public $PasswordStatus;

    /**
     * @var string <p>Default shell path</p>
     */
    public $Shell;

    /**
     * @var integer <p>shell logon capability</p>
     */
    public $ShellLoginStatus;

    /**
     * @var string <p>Status.</p>
     */
    public $Status;

    /**
     * @var string <p>UID</p>
     */
    public $Uid;

    /**
     * @var integer <p>Data update time (Unix timestamp).</p>
     */
    public $UpdateTime;

    /**
     * @var integer <p>Account type. Value: 0: visitor; 1: standard; 2: admin.</p>
     */
    public $UserType;

    /**
     * @param integer $FirstTime <p>First collection time (Unix timestamp).</p>
     * @param string $Gid <p>GID</p>
     * @param string $HomePath <p>Home Directory</p>
     * @param integer $IsDomain <p>Whether it is a domain account</p>
     * @param integer $IsNew <p>Whether to add</p>
     * @param integer $IsRoot <p>Whether it is root</p>
     * @param integer $IsSshLogin <p>Whether SSH remote login is allowed</p>
     * @param integer $IsSudo <p>Whether there is sudo permission.</p>
     * @param integer $LastLoginTime <p>Latest login time (Unix timestamp).</p>
     * @param string $LoginType <p>Login method.</p>
     * @param MachineBaseInfo $MachineInfo <p>Host basic information</p>
     * @param string $Name <p>Name.</p>
     * @param string $PasswordChangeTime <p>Password modification time.</p>
     * @param string $PasswordDueTime <p>Password expiration time.</p>
     * @param integer $PasswordLockDays <p>Password lockout time (days).</p>
     * @param integer $PasswordStatus <p>Password status</p>
     * @param string $Shell <p>Default shell path</p>
     * @param integer $ShellLoginStatus <p>shell logon capability</p>
     * @param string $Status <p>Status.</p>
     * @param string $Uid <p>UID</p>
     * @param integer $UpdateTime <p>Data update time (Unix timestamp).</p>
     * @param integer $UserType <p>Account type. Value: 0: visitor; 1: standard; 2: admin.</p>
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
        if (array_key_exists("FirstTime",$param) and $param["FirstTime"] !== null) {
            $this->FirstTime = $param["FirstTime"];
        }

        if (array_key_exists("Gid",$param) and $param["Gid"] !== null) {
            $this->Gid = $param["Gid"];
        }

        if (array_key_exists("HomePath",$param) and $param["HomePath"] !== null) {
            $this->HomePath = $param["HomePath"];
        }

        if (array_key_exists("IsDomain",$param) and $param["IsDomain"] !== null) {
            $this->IsDomain = $param["IsDomain"];
        }

        if (array_key_exists("IsNew",$param) and $param["IsNew"] !== null) {
            $this->IsNew = $param["IsNew"];
        }

        if (array_key_exists("IsRoot",$param) and $param["IsRoot"] !== null) {
            $this->IsRoot = $param["IsRoot"];
        }

        if (array_key_exists("IsSshLogin",$param) and $param["IsSshLogin"] !== null) {
            $this->IsSshLogin = $param["IsSshLogin"];
        }

        if (array_key_exists("IsSudo",$param) and $param["IsSudo"] !== null) {
            $this->IsSudo = $param["IsSudo"];
        }

        if (array_key_exists("LastLoginTime",$param) and $param["LastLoginTime"] !== null) {
            $this->LastLoginTime = $param["LastLoginTime"];
        }

        if (array_key_exists("LoginType",$param) and $param["LoginType"] !== null) {
            $this->LoginType = $param["LoginType"];
        }

        if (array_key_exists("MachineInfo",$param) and $param["MachineInfo"] !== null) {
            $this->MachineInfo = new MachineBaseInfo();
            $this->MachineInfo->deserialize($param["MachineInfo"]);
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("PasswordChangeTime",$param) and $param["PasswordChangeTime"] !== null) {
            $this->PasswordChangeTime = $param["PasswordChangeTime"];
        }

        if (array_key_exists("PasswordDueTime",$param) and $param["PasswordDueTime"] !== null) {
            $this->PasswordDueTime = $param["PasswordDueTime"];
        }

        if (array_key_exists("PasswordLockDays",$param) and $param["PasswordLockDays"] !== null) {
            $this->PasswordLockDays = $param["PasswordLockDays"];
        }

        if (array_key_exists("PasswordStatus",$param) and $param["PasswordStatus"] !== null) {
            $this->PasswordStatus = $param["PasswordStatus"];
        }

        if (array_key_exists("Shell",$param) and $param["Shell"] !== null) {
            $this->Shell = $param["Shell"];
        }

        if (array_key_exists("ShellLoginStatus",$param) and $param["ShellLoginStatus"] !== null) {
            $this->ShellLoginStatus = $param["ShellLoginStatus"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Uid",$param) and $param["Uid"] !== null) {
            $this->Uid = $param["Uid"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("UserType",$param) and $param["UserType"] !== null) {
            $this->UserType = $param["UserType"];
        }
    }
}
