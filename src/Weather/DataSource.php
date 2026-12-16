<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\Weather;

class DataSource extends \Google\Model
{
  /**
   * Publisher unspecified.
   */
  public const PUBLISHER_PUBLISHER_UNSPECIFIED = 'PUBLISHER_UNSPECIFIED';
  /**
   * Australia Australian Capital Territory
   */
  public const PUBLISHER_AUSTRALIA_ACT_ESA = 'AUSTRALIA_ACT_ESA';
  /**
   * New South Wales
   */
  public const PUBLISHER_AUSTRALIA_NSW_RFS = 'AUSTRALIA_NSW_RFS';
  /**
   * Queensland
   */
  public const PUBLISHER_AUSTRALIA_QLD_QFES = 'AUSTRALIA_QLD_QFES';
  /**
   * South Australia
   */
  public const PUBLISHER_AUSTRALIA_SA_CFS = 'AUSTRALIA_SA_CFS';
  /**
   * Meteoalarm / EUMETNET Austria
   */
  public const PUBLISHER_METEO_ALARM_AT = 'METEO_ALARM_AT';
  /**
   * Bosnia
   */
  public const PUBLISHER_METEO_ALARM_BS = 'METEO_ALARM_BS';
  /**
   * Disaster Agency in Brazil
   */
  public const PUBLISHER_BRAZIL_CENAD = 'BRAZIL_CENAD';
  /**
   * Meteorological Agency in Brazil
   */
  public const PUBLISHER_BRAZIL_INMET = 'BRAZIL_INMET';
  /**
   * Bulgaria
   */
  public const PUBLISHER_METEO_ALARM_BG = 'METEO_ALARM_BG';
  /**
   * Croatia
   */
  public const PUBLISHER_METEO_ALARM_CR = 'METEO_ALARM_CR';
  /**
   * Cyprus
   */
  public const PUBLISHER_METEO_ALARM_CY = 'METEO_ALARM_CY';
  /**
   * Czechia
   */
  public const PUBLISHER_METEO_ALARM_CS = 'METEO_ALARM_CS';
  /**
   * Denmark
   */
  public const PUBLISHER_METEO_ALARM_DK = 'METEO_ALARM_DK';
  /**
   * Ecuador
   */
  public const PUBLISHER_EC_INAMHI = 'EC_INAMHI';
  /**
   * Finland
   */
  public const PUBLISHER_METEO_ALARM_FI = 'METEO_ALARM_FI';
  /**
   * France
   */
  public const PUBLISHER_METEO_ALARM_FR = 'METEO_ALARM_FR';
  /**
   * Germany
   */
  public const PUBLISHER_DE_DWD = 'DE_DWD';
  /**
   * Great Britain
   */
  public const PUBLISHER_METEO_ALARM_GB = 'METEO_ALARM_GB';
  /**
   * Greece
   */
  public const PUBLISHER_METEO_ALARM_GR = 'METEO_ALARM_GR';
  /**
   * Hungary
   */
  public const PUBLISHER_METEO_ALARM_HU = 'METEO_ALARM_HU';
  /**
   * Iceland
   */
  public const PUBLISHER_METEO_ALARM_IS = 'METEO_ALARM_IS';
  /**
   * Ireland
   */
  public const PUBLISHER_METEO_ALARM_IE = 'METEO_ALARM_IE';
  /**
   * Italy
   */
  public const PUBLISHER_METEO_ALARM_IT = 'METEO_ALARM_IT';
  /**
   * Jamaica
   */
  public const PUBLISHER_JM_JMS = 'JM_JMS';
  /**
   * Japan
   */
  public const PUBLISHER_JMA = 'JMA';
  /**
   * Netherlands
   */
  public const PUBLISHER_METEO_ALARM_NL = 'METEO_ALARM_NL';
  /**
   * Latvia
   */
  public const PUBLISHER_METEO_ALARM_LV = 'METEO_ALARM_LV';
  /**
   * Lithuania
   */
  public const PUBLISHER_METEO_ALARM_LT = 'METEO_ALARM_LT';
  /**
   * Luxembourg
   */
  public const PUBLISHER_METEO_ALARM_LU = 'METEO_ALARM_LU';
  /**
   * Mexico CIRES
   */
  public const PUBLISHER_MEXICO_CIRES = 'MEXICO_CIRES';
  /**
   * New Zealand GeoNet
   */
  public const PUBLISHER_NZ_GEONET = 'NZ_GEONET';
  /**
   * MetService
   */
  public const PUBLISHER_NZ_NMS = 'NZ_NMS';
  /**
   * North Macedonia
   */
  public const PUBLISHER_METEO_ALARM_MK = 'METEO_ALARM_MK';
  /**
   * Norway
   */
  public const PUBLISHER_METEO_ALARM_NO = 'METEO_ALARM_NO';
  /**
   * Philippines
   */
  public const PUBLISHER_PHILIPPINES_PAGASA = 'PHILIPPINES_PAGASA';
  /**
   * Poland
   */
  public const PUBLISHER_METEO_ALARM_PL = 'METEO_ALARM_PL';
  /**
   * Portugal
   */
  public const PUBLISHER_METEO_ALARM_PT = 'METEO_ALARM_PT';
  /**
   * Romania
   */
  public const PUBLISHER_METEO_ALARM_RO = 'METEO_ALARM_RO';
  /**
   * Serbia
   */
  public const PUBLISHER_METEO_ALARM_RS = 'METEO_ALARM_RS';
  /**
   * Singapore
   */
  public const PUBLISHER_SG_MSS = 'SG_MSS';
  /**
   * Slovakia
   */
  public const PUBLISHER_METEO_ALARM_SK = 'METEO_ALARM_SK';
  /**
   * Slovenia
   */
  public const PUBLISHER_METEO_ALARM_SI = 'METEO_ALARM_SI';
  /**
   * Solomon Islands
   */
  public const PUBLISHER_SB_MET = 'SB_MET';
  /**
   * Spain
   */
  public const PUBLISHER_METEO_ALARM_ES = 'METEO_ALARM_ES';
  /**
   * Sweden
   */
  public const PUBLISHER_METEO_ALARM_SE = 'METEO_ALARM_SE';
  /**
   * Switzerland
   */
  public const PUBLISHER_METEO_ALARM_CH = 'METEO_ALARM_CH';
  /**
   * Taiwan
   */
  public const PUBLISHER_TAIWAN_NCDR = 'TAIWAN_NCDR';
  /**
   * NOAA
   */
  public const PUBLISHER_NOAA = 'NOAA';
  /**
   * National Tsunami Warning Center
   */
  public const PUBLISHER_WCATWC = 'WCATWC';
  /**
   * The URL of the authority's website.
   *
   * @var string
   */
  public $authorityUri;
  /**
   * Official publisher name. Please note that while this field should be
   * localized, it is not guaranteed that it will be.
   *
   * @var string
   */
  public $name;
  /**
   * Optional. The publisher of the alert.
   *
   * @var string
   */
  public $publisher;

  /**
   * The URL of the authority's website.
   *
   * @param string $authorityUri
   */
  public function setAuthorityUri($authorityUri)
  {
    $this->authorityUri = $authorityUri;
  }
  /**
   * @return string
   */
  public function getAuthorityUri()
  {
    return $this->authorityUri;
  }
  /**
   * Official publisher name. Please note that while this field should be
   * localized, it is not guaranteed that it will be.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Optional. The publisher of the alert.
   *
   * Accepted values: PUBLISHER_UNSPECIFIED, AUSTRALIA_ACT_ESA,
   * AUSTRALIA_NSW_RFS, AUSTRALIA_QLD_QFES, AUSTRALIA_SA_CFS, METEO_ALARM_AT,
   * METEO_ALARM_BS, BRAZIL_CENAD, BRAZIL_INMET, METEO_ALARM_BG, METEO_ALARM_CR,
   * METEO_ALARM_CY, METEO_ALARM_CS, METEO_ALARM_DK, EC_INAMHI, METEO_ALARM_FI,
   * METEO_ALARM_FR, DE_DWD, METEO_ALARM_GB, METEO_ALARM_GR, METEO_ALARM_HU,
   * METEO_ALARM_IS, METEO_ALARM_IE, METEO_ALARM_IT, JM_JMS, JMA,
   * METEO_ALARM_NL, METEO_ALARM_LV, METEO_ALARM_LT, METEO_ALARM_LU,
   * MEXICO_CIRES, NZ_GEONET, NZ_NMS, METEO_ALARM_MK, METEO_ALARM_NO,
   * PHILIPPINES_PAGASA, METEO_ALARM_PL, METEO_ALARM_PT, METEO_ALARM_RO,
   * METEO_ALARM_RS, SG_MSS, METEO_ALARM_SK, METEO_ALARM_SI, SB_MET,
   * METEO_ALARM_ES, METEO_ALARM_SE, METEO_ALARM_CH, TAIWAN_NCDR, NOAA, WCATWC
   *
   * @param self::PUBLISHER_* $publisher
   */
  public function setPublisher($publisher)
  {
    $this->publisher = $publisher;
  }
  /**
   * @return self::PUBLISHER_*
   */
  public function getPublisher()
  {
    return $this->publisher;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(DataSource::class, 'Google_Service_Weather_DataSource');
