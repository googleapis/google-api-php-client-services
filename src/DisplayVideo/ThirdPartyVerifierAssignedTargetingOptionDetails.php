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

namespace Google\Service\DisplayVideo;

class ThirdPartyVerifierAssignedTargetingOptionDetails extends \Google\Model
{
  protected $doubleVerifyType = DoubleVerify::class;
  protected $doubleVerifyDataType = '';
  protected $integralAdScienceType = IntegralAdScience::class;
  protected $integralAdScienceDataType = '';
  protected $peer39Type = Peer39::class;
  protected $peer39DataType = '';

  /**
   * Third party brand verifier -- DoubleVerify.
   *
   * @param DoubleVerify $doubleVerify
   */
  public function setDoubleVerify(DoubleVerify $doubleVerify)
  {
    $this->doubleVerify = $doubleVerify;
  }
  /**
   * @return DoubleVerify
   */
  public function getDoubleVerify()
  {
    return $this->doubleVerify;
  }
  /**
   * Third party brand verifier -- Integral Ad Science.
   *
   * @param IntegralAdScience $integralAdScience
   */
  public function setIntegralAdScience(IntegralAdScience $integralAdScience)
  {
    $this->integralAdScience = $integralAdScience;
  }
  /**
   * @return IntegralAdScience
   */
  public function getIntegralAdScience()
  {
    return $this->integralAdScience;
  }
  /**
   * Third party brand verifier -- Peer39.
   *
   * @param Peer39 $peer39
   */
  public function setPeer39(Peer39 $peer39)
  {
    $this->peer39 = $peer39;
  }
  /**
   * @return Peer39
   */
  public function getPeer39()
  {
    return $this->peer39;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ThirdPartyVerifierAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ThirdPartyVerifierAssignedTargetingOptionDetails');
