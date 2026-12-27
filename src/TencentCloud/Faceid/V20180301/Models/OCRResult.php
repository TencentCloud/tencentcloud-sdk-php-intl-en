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
namespace TencentCloud\Faceid\V20180301\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Content of a single document in the document information
 *
 * @method boolean getIsPass() Obtain <p>Whether the identity authentication or OCR process is successful.</p>
 * @method void setIsPass(boolean $IsPass) Set <p>Whether the identity authentication or OCR process is successful.</p>
 * @method string getCardImageBase64() Obtain <p>Base64 of the front image of the identity document</p>
 * @method void setCardImageBase64(string $CardImageBase64) Set <p>Base64 of the front image of the identity document</p>
 * @method CardInfo getCardInfo() Obtain <p>ID document recognition result</p>
 * @method void setCardInfo(CardInfo $CardInfo) Set <p>ID document recognition result</p>
 * @method NormalCardInfo getNormalCardInfo() Obtain <p>ID document recognition result (when CheckMode value is 4, the OriginalCardInfo field is returned; in other scenarios, the current field is returned)</p>
 * @method void setNormalCardInfo(NormalCardInfo $NormalCardInfo) Set <p>ID document recognition result (when CheckMode value is 4, the OriginalCardInfo field is returned; in other scenarios, the current field is returned)</p>
 * @method string getRequestId() Obtain <p>Request id</p>
 * @method void setRequestId(string $RequestId) Set <p>Request id</p>
 * @method string getCardCutImageBase64() Obtain <p>Base64 of the front cropped image of the identity document</p>
 * @method void setCardCutImageBase64(string $CardCutImageBase64) Set <p>Base64 of the front cropped image of the identity document</p>
 * @method string getCardBackCutImageBase64() Obtain <p>Base64 of the edge-cropped image of the back of an identity document</p>
 * @method void setCardBackCutImageBase64(string $CardBackCutImageBase64) Set <p>Base64 of the edge-cropped image of the back of an identity document</p>
 * @method array getWarnCardInfos() Obtain <p>Alarm code</p><p>Enumeration value:</p><ul><li>-9101: alarm for incomplete document border</li><li>-9102: alarm for document photocopy</li><li>-9103: alarm for document rephotographing</li><li>-9104: document PS alarm</li><li>-9107: document reflective alarm</li><li>-9108: alarm for blurry document</li><li>-9109: alarm capability not enabled</li></ul>
 * @method void setWarnCardInfos(array $WarnCardInfos) Set <p>Alarm code</p><p>Enumeration value:</p><ul><li>-9101: alarm for incomplete document border</li><li>-9102: alarm for document photocopy</li><li>-9103: alarm for document rephotographing</li><li>-9104: document PS alarm</li><li>-9107: document reflective alarm</li><li>-9108: alarm for blurry document</li><li>-9109: alarm capability not enabled</li></ul>
 * @method string getOriginalCardInfo() Obtain <p>Original document recognition information (when CheckMode value is 4, the current field will be returned)</p>
1.HKIDCard: Hong Kong (China) ID Card
- CnName: Chinese name
- EnName: English name
- Sex: Gender
- Birthday: Date of birth
- IdNum: ID card number
- TelexCode: Telegraph code corresponding to the Chinese name
- Permanent: Type of permanent resident ID card. 0: non-permanent; 1: permanent; -1: unknown.
- Symbol: Document symbol printed below the date of birth, e.g. "***AZ"
- FirstIssueDate: Date of first issue
- CurrentIssueDate: Date of most recent issue
- WindowEmbeddedText: Text embedded in the transparent window of the card
- HKIDVersion: Hong Kong ID card version
- HeadImage: Large portrait image on the left side of the card
- SmallHeadImage: Small portrait image on the right side of the card
- WarnCardInfos: Warning codes

2.MLIDCard: Malaysian ID Card
- Name: Name
- ID: ID number
- Sex: Gender
- Address: Address
- Type: Document type
- Birthday: Date of birth
- Image: Card image
- MyKadNumber: Number on the back of the Malaysian ID card (MyKad)
- WarnCardInfos: Warning codes

3.IndonesiaIDCard: Indonesian ID Card
- NIK: ID number
- Nama: Name
- TempatTglLahir: Place / date of birth
- JenisKelamin: Gender
- GolDarah: Blood type
- Alamat: Address
- RTRW: Street
- KelDesa: Village
- Kecamatan: District
- Agama: Religion
- StatusPerkawinan: Marital status
- Perkerjaan: Occupation
- KewargaNegaraan: Nationality
- BerlakuHingga: ID validity period (valid until)
- IssuedDate: Date of issue
- Provinsi: Province
- Kota: City
- Photo: Cropped portrait image
- WarnCardInfos: Warning codes

4.PhilippinesVoteID: Philippines Voter's ID
- VIN: Voter's Identification Number
- LastName: Last name
- FirstName: First name
- MiddleName: Middle name
- Birthday: Date of birth
- CivilStatus: marital status
- Citizenship: Citizenship
- Address: Address
- PrecinctNo: Precinct number
- HeadPortrait: Portrait photo 

5.PhilippinesDrivingLicense: Philippines Driving License
- HeadPortrait: Portrait photo
- Name: Name
- Nationality: Nationality
- Sex: Gender
- Address: Address
- LicenseNo: License number
- ExpiresDate: Expiry date
- AgencyCode: Agency code
- Birthday: Date of birth
- BloodType: Blood type
- Height: Height
- Weight: Body weight
- EyeColor: Eye color
- DLCodes: Driving license category codes
- Restrictions: Numeric restriction codes
- Conditions: Additional driving conditions

6.PhilippinesTinID: Philippines TIN ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- IssueDate: Date of issue
- RDO: Revenue District Office code
- Address: Address
- HeadPortrait: Portrait photo

7.PhilippinesSSSID: Philippines SSS ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- HeadPortrait: Portrait photo

8.PhilippinesUMID: Philippines UMID
- CRN: Common Reference Number
- Surname: Surname
- GivenName: Given name
- MiddleName: Middle name
- Sex: Gender
- Birthday: Date of birth
- Address: Address
- HeadPortrait: Portrait photo

9.InternationalIDPassport: Passports of the Hong Kong, Macao and Taiwan regions and foreign passports
-  ID: ID number
-   Surname: Surname
-   GivEnName: Given name
-   Name: Full name
-   Type: Type
-   DateOfBirth: Date of birth
-   Sex: Gender
-   IssuingCountry: Issuing country
-   Nationality: Nationality
-   DateOfExpiration: Expiry date
-   CodeSet: First MRZ code line at the bottom
-   CodeCrc: Second MRZ code line at the bottom
-   Image: Portrait image in the document
-   WarnCardInfos: Warning codes

10.ThailandIDCard: Thai ID Card
- ID: ID number
- ThaiName: Name in Thai
- EnFirstName: English first name
- EnLastName: English last name
- Birthday: Date of birth in Thai
- EnBirthday: Date of birth in English
- IssueDate: Date of issue in Thai
- EnIssueDate: Date of issue in English
- ExpirationDate: Date of expiry in Thai
- EnExpirationDate: Date of expiry in English
- Address: Address
- Religion: Religion
- SerialNumber: Serial number
- PortraitImage: Portrait photo on the card
- LaserID: laser ID
- WarnCardInfos: Warning codes

11.SingaporeIDCard: Singapore ID Card
- ChName: Chinese name
- EnName: English name
- Sex: Gender
- CountryOfBirth: Country of birth
- Birthday: Date of birth
- ID: ID number
- Race: Race
- Photo: Photo
- WarnCardInfos: Warning codes

12.MainlandIDCard: Mainland China ID Card
- Name: Name
- Sex: Gender
- Nation: Ethnicity
- Birth: Date of birth
- Address: Address
- IdNum: ID card number
- PortraitImage: Portrait on the ID card
- Authority: Issuing authority
- ValidDate: Validity period of the document
- WarnCardInfos: Warning codes
 * @method void setOriginalCardInfo(string $OriginalCardInfo) Set <p>Original document recognition information (when CheckMode value is 4, the current field will be returned)</p>
1.HKIDCard: Hong Kong (China) ID Card
- CnName: Chinese name
- EnName: English name
- Sex: Gender
- Birthday: Date of birth
- IdNum: ID card number
- TelexCode: Telegraph code corresponding to the Chinese name
- Permanent: Type of permanent resident ID card. 0: non-permanent; 1: permanent; -1: unknown.
- Symbol: Document symbol printed below the date of birth, e.g. "***AZ"
- FirstIssueDate: Date of first issue
- CurrentIssueDate: Date of most recent issue
- WindowEmbeddedText: Text embedded in the transparent window of the card
- HKIDVersion: Hong Kong ID card version
- HeadImage: Large portrait image on the left side of the card
- SmallHeadImage: Small portrait image on the right side of the card
- WarnCardInfos: Warning codes

2.MLIDCard: Malaysian ID Card
- Name: Name
- ID: ID number
- Sex: Gender
- Address: Address
- Type: Document type
- Birthday: Date of birth
- Image: Card image
- MyKadNumber: Number on the back of the Malaysian ID card (MyKad)
- WarnCardInfos: Warning codes

3.IndonesiaIDCard: Indonesian ID Card
- NIK: ID number
- Nama: Name
- TempatTglLahir: Place / date of birth
- JenisKelamin: Gender
- GolDarah: Blood type
- Alamat: Address
- RTRW: Street
- KelDesa: Village
- Kecamatan: District
- Agama: Religion
- StatusPerkawinan: Marital status
- Perkerjaan: Occupation
- KewargaNegaraan: Nationality
- BerlakuHingga: ID validity period (valid until)
- IssuedDate: Date of issue
- Provinsi: Province
- Kota: City
- Photo: Cropped portrait image
- WarnCardInfos: Warning codes

4.PhilippinesVoteID: Philippines Voter's ID
- VIN: Voter's Identification Number
- LastName: Last name
- FirstName: First name
- MiddleName: Middle name
- Birthday: Date of birth
- CivilStatus: marital status
- Citizenship: Citizenship
- Address: Address
- PrecinctNo: Precinct number
- HeadPortrait: Portrait photo 

5.PhilippinesDrivingLicense: Philippines Driving License
- HeadPortrait: Portrait photo
- Name: Name
- Nationality: Nationality
- Sex: Gender
- Address: Address
- LicenseNo: License number
- ExpiresDate: Expiry date
- AgencyCode: Agency code
- Birthday: Date of birth
- BloodType: Blood type
- Height: Height
- Weight: Body weight
- EyeColor: Eye color
- DLCodes: Driving license category codes
- Restrictions: Numeric restriction codes
- Conditions: Additional driving conditions

6.PhilippinesTinID: Philippines TIN ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- IssueDate: Date of issue
- RDO: Revenue District Office code
- Address: Address
- HeadPortrait: Portrait photo

7.PhilippinesSSSID: Philippines SSS ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- HeadPortrait: Portrait photo

8.PhilippinesUMID: Philippines UMID
- CRN: Common Reference Number
- Surname: Surname
- GivenName: Given name
- MiddleName: Middle name
- Sex: Gender
- Birthday: Date of birth
- Address: Address
- HeadPortrait: Portrait photo

9.InternationalIDPassport: Passports of the Hong Kong, Macao and Taiwan regions and foreign passports
-  ID: ID number
-   Surname: Surname
-   GivEnName: Given name
-   Name: Full name
-   Type: Type
-   DateOfBirth: Date of birth
-   Sex: Gender
-   IssuingCountry: Issuing country
-   Nationality: Nationality
-   DateOfExpiration: Expiry date
-   CodeSet: First MRZ code line at the bottom
-   CodeCrc: Second MRZ code line at the bottom
-   Image: Portrait image in the document
-   WarnCardInfos: Warning codes

10.ThailandIDCard: Thai ID Card
- ID: ID number
- ThaiName: Name in Thai
- EnFirstName: English first name
- EnLastName: English last name
- Birthday: Date of birth in Thai
- EnBirthday: Date of birth in English
- IssueDate: Date of issue in Thai
- EnIssueDate: Date of issue in English
- ExpirationDate: Date of expiry in Thai
- EnExpirationDate: Date of expiry in English
- Address: Address
- Religion: Religion
- SerialNumber: Serial number
- PortraitImage: Portrait photo on the card
- LaserID: laser ID
- WarnCardInfos: Warning codes

11.SingaporeIDCard: Singapore ID Card
- ChName: Chinese name
- EnName: English name
- Sex: Gender
- CountryOfBirth: Country of birth
- Birthday: Date of birth
- ID: ID number
- Race: Race
- Photo: Photo
- WarnCardInfos: Warning codes

12.MainlandIDCard: Mainland China ID Card
- Name: Name
- Sex: Gender
- Nation: Ethnicity
- Birth: Date of birth
- Address: Address
- IdNum: ID card number
- PortraitImage: Portrait on the ID card
- Authority: Issuing authority
- ValidDate: Validity period of the document
- WarnCardInfos: Warning codes
 * @method string getHeadImageBase64() Obtain <p>Portrait matting in the document</p>
 * @method void setHeadImageBase64(string $HeadImageBase64) Set <p>Portrait matting in the document</p>
 * @method string getCardBackImageBase64() Obtain <p>Base64 of the back image of the identity document</p>
 * @method void setCardBackImageBase64(string $CardBackImageBase64) Set <p>Base64 of the back image of the identity document</p>
 * @method string getCardResultStatus() Obtain Card verification status:
PROCESSING: Verification is in progress.
COMPLETED: Verification completed with no alerts.
ABNORMAL: Verification completed with alerts raised.
 * @method void setCardResultStatus(string $CardResultStatus) Set Card verification status:
PROCESSING: Verification is in progress.
COMPLETED: Verification completed with no alerts.
ABNORMAL: Verification completed with alerts raised.
 */
class OCRResult extends AbstractModel
{
    /**
     * @var boolean <p>Whether the identity authentication or OCR process is successful.</p>
     */
    public $IsPass;

    /**
     * @var string <p>Base64 of the front image of the identity document</p>
     */
    public $CardImageBase64;

    /**
     * @var CardInfo <p>ID document recognition result</p>
     * @deprecated
     */
    public $CardInfo;

    /**
     * @var NormalCardInfo <p>ID document recognition result (when CheckMode value is 4, the OriginalCardInfo field is returned; in other scenarios, the current field is returned)</p>
     */
    public $NormalCardInfo;

    /**
     * @var string <p>Request id</p>
     */
    public $RequestId;

    /**
     * @var string <p>Base64 of the front cropped image of the identity document</p>
     */
    public $CardCutImageBase64;

    /**
     * @var string <p>Base64 of the edge-cropped image of the back of an identity document</p>
     */
    public $CardBackCutImageBase64;

    /**
     * @var array <p>Alarm code</p><p>Enumeration value:</p><ul><li>-9101: alarm for incomplete document border</li><li>-9102: alarm for document photocopy</li><li>-9103: alarm for document rephotographing</li><li>-9104: document PS alarm</li><li>-9107: document reflective alarm</li><li>-9108: alarm for blurry document</li><li>-9109: alarm capability not enabled</li></ul>
     */
    public $WarnCardInfos;

    /**
     * @var string <p>Original document recognition information (when CheckMode value is 4, the current field will be returned)</p>
1.HKIDCard: Hong Kong (China) ID Card
- CnName: Chinese name
- EnName: English name
- Sex: Gender
- Birthday: Date of birth
- IdNum: ID card number
- TelexCode: Telegraph code corresponding to the Chinese name
- Permanent: Type of permanent resident ID card. 0: non-permanent; 1: permanent; -1: unknown.
- Symbol: Document symbol printed below the date of birth, e.g. "***AZ"
- FirstIssueDate: Date of first issue
- CurrentIssueDate: Date of most recent issue
- WindowEmbeddedText: Text embedded in the transparent window of the card
- HKIDVersion: Hong Kong ID card version
- HeadImage: Large portrait image on the left side of the card
- SmallHeadImage: Small portrait image on the right side of the card
- WarnCardInfos: Warning codes

2.MLIDCard: Malaysian ID Card
- Name: Name
- ID: ID number
- Sex: Gender
- Address: Address
- Type: Document type
- Birthday: Date of birth
- Image: Card image
- MyKadNumber: Number on the back of the Malaysian ID card (MyKad)
- WarnCardInfos: Warning codes

3.IndonesiaIDCard: Indonesian ID Card
- NIK: ID number
- Nama: Name
- TempatTglLahir: Place / date of birth
- JenisKelamin: Gender
- GolDarah: Blood type
- Alamat: Address
- RTRW: Street
- KelDesa: Village
- Kecamatan: District
- Agama: Religion
- StatusPerkawinan: Marital status
- Perkerjaan: Occupation
- KewargaNegaraan: Nationality
- BerlakuHingga: ID validity period (valid until)
- IssuedDate: Date of issue
- Provinsi: Province
- Kota: City
- Photo: Cropped portrait image
- WarnCardInfos: Warning codes

4.PhilippinesVoteID: Philippines Voter's ID
- VIN: Voter's Identification Number
- LastName: Last name
- FirstName: First name
- MiddleName: Middle name
- Birthday: Date of birth
- CivilStatus: marital status
- Citizenship: Citizenship
- Address: Address
- PrecinctNo: Precinct number
- HeadPortrait: Portrait photo 

5.PhilippinesDrivingLicense: Philippines Driving License
- HeadPortrait: Portrait photo
- Name: Name
- Nationality: Nationality
- Sex: Gender
- Address: Address
- LicenseNo: License number
- ExpiresDate: Expiry date
- AgencyCode: Agency code
- Birthday: Date of birth
- BloodType: Blood type
- Height: Height
- Weight: Body weight
- EyeColor: Eye color
- DLCodes: Driving license category codes
- Restrictions: Numeric restriction codes
- Conditions: Additional driving conditions

6.PhilippinesTinID: Philippines TIN ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- IssueDate: Date of issue
- RDO: Revenue District Office code
- Address: Address
- HeadPortrait: Portrait photo

7.PhilippinesSSSID: Philippines SSS ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- HeadPortrait: Portrait photo

8.PhilippinesUMID: Philippines UMID
- CRN: Common Reference Number
- Surname: Surname
- GivenName: Given name
- MiddleName: Middle name
- Sex: Gender
- Birthday: Date of birth
- Address: Address
- HeadPortrait: Portrait photo

9.InternationalIDPassport: Passports of the Hong Kong, Macao and Taiwan regions and foreign passports
-  ID: ID number
-   Surname: Surname
-   GivEnName: Given name
-   Name: Full name
-   Type: Type
-   DateOfBirth: Date of birth
-   Sex: Gender
-   IssuingCountry: Issuing country
-   Nationality: Nationality
-   DateOfExpiration: Expiry date
-   CodeSet: First MRZ code line at the bottom
-   CodeCrc: Second MRZ code line at the bottom
-   Image: Portrait image in the document
-   WarnCardInfos: Warning codes

10.ThailandIDCard: Thai ID Card
- ID: ID number
- ThaiName: Name in Thai
- EnFirstName: English first name
- EnLastName: English last name
- Birthday: Date of birth in Thai
- EnBirthday: Date of birth in English
- IssueDate: Date of issue in Thai
- EnIssueDate: Date of issue in English
- ExpirationDate: Date of expiry in Thai
- EnExpirationDate: Date of expiry in English
- Address: Address
- Religion: Religion
- SerialNumber: Serial number
- PortraitImage: Portrait photo on the card
- LaserID: laser ID
- WarnCardInfos: Warning codes

11.SingaporeIDCard: Singapore ID Card
- ChName: Chinese name
- EnName: English name
- Sex: Gender
- CountryOfBirth: Country of birth
- Birthday: Date of birth
- ID: ID number
- Race: Race
- Photo: Photo
- WarnCardInfos: Warning codes

12.MainlandIDCard: Mainland China ID Card
- Name: Name
- Sex: Gender
- Nation: Ethnicity
- Birth: Date of birth
- Address: Address
- IdNum: ID card number
- PortraitImage: Portrait on the ID card
- Authority: Issuing authority
- ValidDate: Validity period of the document
- WarnCardInfos: Warning codes
     */
    public $OriginalCardInfo;

    /**
     * @var string <p>Portrait matting in the document</p>
     */
    public $HeadImageBase64;

    /**
     * @var string <p>Base64 of the back image of the identity document</p>
     */
    public $CardBackImageBase64;

    /**
     * @var string Card verification status:
PROCESSING: Verification is in progress.
COMPLETED: Verification completed with no alerts.
ABNORMAL: Verification completed with alerts raised.
     */
    public $CardResultStatus;

    /**
     * @param boolean $IsPass <p>Whether the identity authentication or OCR process is successful.</p>
     * @param string $CardImageBase64 <p>Base64 of the front image of the identity document</p>
     * @param CardInfo $CardInfo <p>ID document recognition result</p>
     * @param NormalCardInfo $NormalCardInfo <p>ID document recognition result (when CheckMode value is 4, the OriginalCardInfo field is returned; in other scenarios, the current field is returned)</p>
     * @param string $RequestId <p>Request id</p>
     * @param string $CardCutImageBase64 <p>Base64 of the front cropped image of the identity document</p>
     * @param string $CardBackCutImageBase64 <p>Base64 of the edge-cropped image of the back of an identity document</p>
     * @param array $WarnCardInfos <p>Alarm code</p><p>Enumeration value:</p><ul><li>-9101: alarm for incomplete document border</li><li>-9102: alarm for document photocopy</li><li>-9103: alarm for document rephotographing</li><li>-9104: document PS alarm</li><li>-9107: document reflective alarm</li><li>-9108: alarm for blurry document</li><li>-9109: alarm capability not enabled</li></ul>
     * @param string $OriginalCardInfo <p>Original document recognition information (when CheckMode value is 4, the current field will be returned)</p>
1.HKIDCard: Hong Kong (China) ID Card
- CnName: Chinese name
- EnName: English name
- Sex: Gender
- Birthday: Date of birth
- IdNum: ID card number
- TelexCode: Telegraph code corresponding to the Chinese name
- Permanent: Type of permanent resident ID card. 0: non-permanent; 1: permanent; -1: unknown.
- Symbol: Document symbol printed below the date of birth, e.g. "***AZ"
- FirstIssueDate: Date of first issue
- CurrentIssueDate: Date of most recent issue
- WindowEmbeddedText: Text embedded in the transparent window of the card
- HKIDVersion: Hong Kong ID card version
- HeadImage: Large portrait image on the left side of the card
- SmallHeadImage: Small portrait image on the right side of the card
- WarnCardInfos: Warning codes

2.MLIDCard: Malaysian ID Card
- Name: Name
- ID: ID number
- Sex: Gender
- Address: Address
- Type: Document type
- Birthday: Date of birth
- Image: Card image
- MyKadNumber: Number on the back of the Malaysian ID card (MyKad)
- WarnCardInfos: Warning codes

3.IndonesiaIDCard: Indonesian ID Card
- NIK: ID number
- Nama: Name
- TempatTglLahir: Place / date of birth
- JenisKelamin: Gender
- GolDarah: Blood type
- Alamat: Address
- RTRW: Street
- KelDesa: Village
- Kecamatan: District
- Agama: Religion
- StatusPerkawinan: Marital status
- Perkerjaan: Occupation
- KewargaNegaraan: Nationality
- BerlakuHingga: ID validity period (valid until)
- IssuedDate: Date of issue
- Provinsi: Province
- Kota: City
- Photo: Cropped portrait image
- WarnCardInfos: Warning codes

4.PhilippinesVoteID: Philippines Voter's ID
- VIN: Voter's Identification Number
- LastName: Last name
- FirstName: First name
- MiddleName: Middle name
- Birthday: Date of birth
- CivilStatus: marital status
- Citizenship: Citizenship
- Address: Address
- PrecinctNo: Precinct number
- HeadPortrait: Portrait photo 

5.PhilippinesDrivingLicense: Philippines Driving License
- HeadPortrait: Portrait photo
- Name: Name
- Nationality: Nationality
- Sex: Gender
- Address: Address
- LicenseNo: License number
- ExpiresDate: Expiry date
- AgencyCode: Agency code
- Birthday: Date of birth
- BloodType: Blood type
- Height: Height
- Weight: Body weight
- EyeColor: Eye color
- DLCodes: Driving license category codes
- Restrictions: Numeric restriction codes
- Conditions: Additional driving conditions

6.PhilippinesTinID: Philippines TIN ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- IssueDate: Date of issue
- RDO: Revenue District Office code
- Address: Address
- HeadPortrait: Portrait photo

7.PhilippinesSSSID: Philippines SSS ID
- LicenseNumber: Document number
- FullName: Full name
- GivenName: Given name
- MiddleName: Middle name
- LastName: Last name
- Birthday: Date of birth
- HeadPortrait: Portrait photo

8.PhilippinesUMID: Philippines UMID
- CRN: Common Reference Number
- Surname: Surname
- GivenName: Given name
- MiddleName: Middle name
- Sex: Gender
- Birthday: Date of birth
- Address: Address
- HeadPortrait: Portrait photo

9.InternationalIDPassport: Passports of the Hong Kong, Macao and Taiwan regions and foreign passports
-  ID: ID number
-   Surname: Surname
-   GivEnName: Given name
-   Name: Full name
-   Type: Type
-   DateOfBirth: Date of birth
-   Sex: Gender
-   IssuingCountry: Issuing country
-   Nationality: Nationality
-   DateOfExpiration: Expiry date
-   CodeSet: First MRZ code line at the bottom
-   CodeCrc: Second MRZ code line at the bottom
-   Image: Portrait image in the document
-   WarnCardInfos: Warning codes

10.ThailandIDCard: Thai ID Card
- ID: ID number
- ThaiName: Name in Thai
- EnFirstName: English first name
- EnLastName: English last name
- Birthday: Date of birth in Thai
- EnBirthday: Date of birth in English
- IssueDate: Date of issue in Thai
- EnIssueDate: Date of issue in English
- ExpirationDate: Date of expiry in Thai
- EnExpirationDate: Date of expiry in English
- Address: Address
- Religion: Religion
- SerialNumber: Serial number
- PortraitImage: Portrait photo on the card
- LaserID: laser ID
- WarnCardInfos: Warning codes

11.SingaporeIDCard: Singapore ID Card
- ChName: Chinese name
- EnName: English name
- Sex: Gender
- CountryOfBirth: Country of birth
- Birthday: Date of birth
- ID: ID number
- Race: Race
- Photo: Photo
- WarnCardInfos: Warning codes

12.MainlandIDCard: Mainland China ID Card
- Name: Name
- Sex: Gender
- Nation: Ethnicity
- Birth: Date of birth
- Address: Address
- IdNum: ID card number
- PortraitImage: Portrait on the ID card
- Authority: Issuing authority
- ValidDate: Validity period of the document
- WarnCardInfos: Warning codes
     * @param string $HeadImageBase64 <p>Portrait matting in the document</p>
     * @param string $CardBackImageBase64 <p>Base64 of the back image of the identity document</p>
     * @param string $CardResultStatus Card verification status:
PROCESSING: Verification is in progress.
COMPLETED: Verification completed with no alerts.
ABNORMAL: Verification completed with alerts raised.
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
        if (array_key_exists("IsPass",$param) and $param["IsPass"] !== null) {
            $this->IsPass = $param["IsPass"];
        }

        if (array_key_exists("CardImageBase64",$param) and $param["CardImageBase64"] !== null) {
            $this->CardImageBase64 = $param["CardImageBase64"];
        }

        if (array_key_exists("CardInfo",$param) and $param["CardInfo"] !== null) {
            $this->CardInfo = new CardInfo();
            $this->CardInfo->deserialize($param["CardInfo"]);
        }

        if (array_key_exists("NormalCardInfo",$param) and $param["NormalCardInfo"] !== null) {
            $this->NormalCardInfo = new NormalCardInfo();
            $this->NormalCardInfo->deserialize($param["NormalCardInfo"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }

        if (array_key_exists("CardCutImageBase64",$param) and $param["CardCutImageBase64"] !== null) {
            $this->CardCutImageBase64 = $param["CardCutImageBase64"];
        }

        if (array_key_exists("CardBackCutImageBase64",$param) and $param["CardBackCutImageBase64"] !== null) {
            $this->CardBackCutImageBase64 = $param["CardBackCutImageBase64"];
        }

        if (array_key_exists("WarnCardInfos",$param) and $param["WarnCardInfos"] !== null) {
            $this->WarnCardInfos = $param["WarnCardInfos"];
        }

        if (array_key_exists("OriginalCardInfo",$param) and $param["OriginalCardInfo"] !== null) {
            $this->OriginalCardInfo = $param["OriginalCardInfo"];
        }

        if (array_key_exists("HeadImageBase64",$param) and $param["HeadImageBase64"] !== null) {
            $this->HeadImageBase64 = $param["HeadImageBase64"];
        }

        if (array_key_exists("CardBackImageBase64",$param) and $param["CardBackImageBase64"] !== null) {
            $this->CardBackImageBase64 = $param["CardBackImageBase64"];
        }

        if (array_key_exists("CardResultStatus",$param) and $param["CardResultStatus"] !== null) {
            $this->CardResultStatus = $param["CardResultStatus"];
        }
    }
}
