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

class CustomerManagedCertificateConfig extends \Google\Collection
{
  /**
   * Unspecified intent.
   */
  public const INTENT_INTENT_UNSPECIFIED = 'INTENT_UNSPECIFIED';
  /**
   * Configures customer-managed certificates for pg_logical extension to
   * achieve mTLS authentication.
   */
  public const INTENT_PG_LOGICAL = 'PG_LOGICAL';
  /**
   * Configures customer-managed certificates for built-in PostgreSQL native
   * replication to achieve mTLS authentication. Supported for Cloud SQL for
   * PostgreSQL 10 and later.
   */
  public const INTENT_NATIVE_REPLICATION = 'NATIVE_REPLICATION';
  protected $collection_key = 'customerManagedCertificates';
  /**
   * Output only. The name of the customer managed certificate configuration.
   * This name will be used to identify a certificate bundle.
   *
   * @var string
   */
  public $bundle;
  protected $customerManagedCertificatesType = CustomerManagedCertificate::class;
  protected $customerManagedCertificatesDataType = 'array';
  /**
   * Required. The intent for this customer managed certificate configuration.
   *
   * @var string
   */
  public $intent;
  protected $primaryDnsRecordType = DNSEntry::class;
  protected $primaryDnsRecordDataType = '';

  /**
   * Output only. The name of the customer managed certificate configuration.
   * This name will be used to identify a certificate bundle.
   *
   * @param string $bundle
   */
  public function setBundle($bundle)
  {
    $this->bundle = $bundle;
  }
  /**
   * @return string
   */
  public function getBundle()
  {
    return $this->bundle;
  }
  /**
   * Required. The server CA certificate, client key and client certificate. You
   * can specify up to 3 certificates in a bundle.
   *
   * @param CustomerManagedCertificate[] $customerManagedCertificates
   */
  public function setCustomerManagedCertificates($customerManagedCertificates)
  {
    $this->customerManagedCertificates = $customerManagedCertificates;
  }
  /**
   * @return CustomerManagedCertificate[]
   */
  public function getCustomerManagedCertificates()
  {
    return $this->customerManagedCertificates;
  }
  /**
   * Required. The intent for this customer managed certificate configuration.
   *
   * Accepted values: INTENT_UNSPECIFIED, PG_LOGICAL, NATIVE_REPLICATION
   *
   * @param self::INTENT_* $intent
   */
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  /**
   * @return self::INTENT_*
   */
  public function getIntent()
  {
    return $this->intent;
  }
  /**
   * DNS name associated with the primary instance in a replication topology.
   * This is needed to insert a DNS entry in a replica VM.
   *
   * @param DNSEntry $primaryDnsRecord
   */
  public function setPrimaryDnsRecord(DNSEntry $primaryDnsRecord)
  {
    $this->primaryDnsRecord = $primaryDnsRecord;
  }
  /**
   * @return DNSEntry
   */
  public function getPrimaryDnsRecord()
  {
    return $this->primaryDnsRecord;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CustomerManagedCertificateConfig::class, 'Google_Service_SQLAdmin_CustomerManagedCertificateConfig');
