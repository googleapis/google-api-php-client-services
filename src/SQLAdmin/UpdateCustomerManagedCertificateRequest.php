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

namespace Google\Service\SQLAdmin;

class UpdateCustomerManagedCertificateRequest extends \Google\Model
{
  /**
   * Optional. If set to true, and the customer managed certificate bundle
   * configuration is not found, a new customer managed certificate bundle
   * configuration will be created. In this situation, `update_mask` is ignored.
   *
   * @var bool
   */
  public $allowMissing;
  protected $customerManagedCertificateConfigType = CustomerManagedCertificateConfig::class;
  protected $customerManagedCertificateConfigDataType = '';
  /**
   * Optional. The list of fields to be updated.
   *
   * @var string
   */
  public $updateMask;

  /**
   * Optional. If set to true, and the customer managed certificate bundle
   * configuration is not found, a new customer managed certificate bundle
   * configuration will be created. In this situation, `update_mask` is ignored.
   *
   * @param bool $allowMissing
   */
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  /**
   * @return bool
   */
  public function getAllowMissing()
  {
    return $this->allowMissing;
  }
  /**
   * Required. The customer managed certificate bundle SSL configuration to
   * update.
   *
   * @param CustomerManagedCertificateConfig $customerManagedCertificateConfig
   */
  public function setCustomerManagedCertificateConfig(CustomerManagedCertificateConfig $customerManagedCertificateConfig)
  {
    $this->customerManagedCertificateConfig = $customerManagedCertificateConfig;
  }
  /**
   * @return CustomerManagedCertificateConfig
   */
  public function getCustomerManagedCertificateConfig()
  {
    return $this->customerManagedCertificateConfig;
  }
  /**
   * Optional. The list of fields to be updated.
   *
   * @param string $updateMask
   */
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  /**
   * @return string
   */
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(UpdateCustomerManagedCertificateRequest::class, 'Google_Service_SQLAdmin_UpdateCustomerManagedCertificateRequest');
