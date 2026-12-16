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

class ListCustomerManagedCertificatesResponse extends \Google\Collection
{
  protected $collection_key = 'customerManagedCertificates';
  protected $customerManagedCertificatesType = CustomerManagedCertificateConfig::class;
  protected $customerManagedCertificatesDataType = 'array';

  /**
   * Required. List of customer managed SSL configurations for the instance.
   * Note: Sensitive private keys (e.g., PEER_CLIENT_KEY) are redacted in this
   * response.
   *
   * @param CustomerManagedCertificateConfig[] $customerManagedCertificates
   */
  public function setCustomerManagedCertificates($customerManagedCertificates)
  {
    $this->customerManagedCertificates = $customerManagedCertificates;
  }
  /**
   * @return CustomerManagedCertificateConfig[]
   */
  public function getCustomerManagedCertificates()
  {
    return $this->customerManagedCertificates;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ListCustomerManagedCertificatesResponse::class, 'Google_Service_SQLAdmin_ListCustomerManagedCertificatesResponse');
