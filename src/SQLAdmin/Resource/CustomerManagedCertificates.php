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

namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\ListCustomerManagedCertificatesResponse;
use Google\Service\SQLAdmin\Operation;
use Google\Service\SQLAdmin\UpdateCustomerManagedCertificateRequest;

/**
 * The "customerManagedCertificates" collection of methods.
 * Typical usage is:
 *  <code>
 *   $sqladminService = new Google\Service\SQLAdmin(...);
 *   $customerManagedCertificates = $sqladminService->customerManagedCertificates;
 *  </code>
 */
class CustomerManagedCertificates extends \Google\Service\Resource
{
  /**
   * Delete customer managed certificate bundle for an existing Cloud SQL
   * instance. (customerManagedCertificates.delete)
   *
   * @param string $project Required. Project ID of the project that contains the
   * instance.
   * @param string $instance Required. Cloud SQL instance ID. This does not
   * include the project ID.
   * @param string $certificateBundle Required. Name tag of the customer managed
   * certificate bundle to delete. It must start with a letter, be alphanumeric,
   * and have a maximum length of 10 characters.
   * @param array $optParams Optional parameters.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function delete($project, $instance, $certificateBundle, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'certificateBundle' => $certificateBundle];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  /**
   * List all customer managed certificate bundles for an existing Cloud SQL
   * instance. (customerManagedCertificates.listCustomerManagedCertificates)
   *
   * @param string $project Required. Project ID of the project that contains the
   * instance.
   * @param string $instance Required. Cloud SQL instance ID. This does not
   * include the project ID.
   * @param array $optParams Optional parameters.
   * @return ListCustomerManagedCertificatesResponse
   * @throws \Google\Service\Exception
   */
  public function listCustomerManagedCertificates($project, $instance, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCustomerManagedCertificatesResponse::class);
  }
  /**
   * Upload and update customer managed certificate bundle for an existing Cloud
   * SQL instance. (customerManagedCertificates.update)
   *
   * @param string $project Required. Project ID of the project that contains the
   * instance.
   * @param string $instance Required. Cloud SQL instance ID. This does not
   * include the project ID.
   * @param string $certificateBundle Required. Name tag of the customer managed
   * certificate bundle to update. It must start with a letter, be alphanumeric,
   * and have a maximum length of 10 characters.
   * @param UpdateCustomerManagedCertificateRequest $postBody
   * @param array $optParams Optional parameters.
   * @return Operation
   * @throws \Google\Service\Exception
   */
  public function update($project, $instance, $certificateBundle, UpdateCustomerManagedCertificateRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'instance' => $instance, 'certificateBundle' => $certificateBundle, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CustomerManagedCertificates::class, 'Google_Service_SQLAdmin_Resource_CustomerManagedCertificates');
