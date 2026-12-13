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

namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DetectContentResponseC2paResultManifest extends \Google\Collection
{
  protected $collection_key = 'creationTypes';
  /**
   * Output only. Actions recorded in the C2PA manifest.
   *
   * @var string[]
   */
  public $actions;
  /**
   * Output only. Claim generator software or hardware recorded in the C2PA
   * manifest.
   *
   * @var string
   */
  public $claimGenerator;
  /**
   * Output only. Creation types asserted in the C2PA manifest.
   *
   * @var string[]
   */
  public $creationTypes;
  /**
   * Output only. Timestamp when the C2PA manifest was signed.
   *
   * @var string
   */
  public $signTime;
  /**
   * Output only. Common name of the certificate that signed the C2PA manifest.
   *
   * @var string
   */
  public $signerCommonName;
  /**
   * Output only. Organization of the entity that signed the C2PA manifest.
   *
   * @var string
   */
  public $signerOrganization;

  /**
   * Output only. Actions recorded in the C2PA manifest.
   *
   * @param string[] $actions
   */
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  /**
   * @return string[]
   */
  public function getActions()
  {
    return $this->actions;
  }
  /**
   * Output only. Claim generator software or hardware recorded in the C2PA
   * manifest.
   *
   * @param string $claimGenerator
   */
  public function setClaimGenerator($claimGenerator)
  {
    $this->claimGenerator = $claimGenerator;
  }
  /**
   * @return string
   */
  public function getClaimGenerator()
  {
    return $this->claimGenerator;
  }
  /**
   * Output only. Creation types asserted in the C2PA manifest.
   *
   * @param string[] $creationTypes
   */
  public function setCreationTypes($creationTypes)
  {
    $this->creationTypes = $creationTypes;
  }
  /**
   * @return string[]
   */
  public function getCreationTypes()
  {
    return $this->creationTypes;
  }
  /**
   * Output only. Timestamp when the C2PA manifest was signed.
   *
   * @param string $signTime
   */
  public function setSignTime($signTime)
  {
    $this->signTime = $signTime;
  }
  /**
   * @return string
   */
  public function getSignTime()
  {
    return $this->signTime;
  }
  /**
   * Output only. Common name of the certificate that signed the C2PA manifest.
   *
   * @param string $signerCommonName
   */
  public function setSignerCommonName($signerCommonName)
  {
    $this->signerCommonName = $signerCommonName;
  }
  /**
   * @return string
   */
  public function getSignerCommonName()
  {
    return $this->signerCommonName;
  }
  /**
   * Output only. Organization of the entity that signed the C2PA manifest.
   *
   * @param string $signerOrganization
   */
  public function setSignerOrganization($signerOrganization)
  {
    $this->signerOrganization = $signerOrganization;
  }
  /**
   * @return string
   */
  public function getSignerOrganization()
  {
    return $this->signerOrganization;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudAiplatformV1DetectContentResponseC2paResultManifest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DetectContentResponseC2paResultManifest');
