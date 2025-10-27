// secret-manager.js - Cloud Secret Manager integration
const { SecretManagerServiceClient } = require('@google-cloud/secret-manager');

class SecretManager {
    constructor() {
        this.client = new SecretManagerServiceClient();
        this.projectId = process.env.GOOGLE_CLOUD_PROJECT;
        this.cache = new Map();
    }

    /**
     * Get a secret value from Cloud Secret Manager
     * @param {string} secretName - Name of the secret
     * @param {boolean} useCache - Whether to use cached value (default: true)
     * @returns {Promise<string>} Secret value
     */
    async getSecret(secretName, useCache = true) {
        // Return cached value if available and caching is enabled
        if (useCache && this.cache.has(secretName)) {
            return this.cache.get(secretName);
        }

        try {
            const [version] = await this.client.accessSecretVersion({
                name: `projects/${this.projectId}/secrets/${secretName}/versions/latest`,
            });

            const secretValue = version.payload.data.toString();
            
            // Cache the secret value
            if (useCache) {
                this.cache.set(secretName, secretValue);
            }

            return secretValue;
        } catch (error) {
            console.error(`Failed to retrieve secret ${secretName}:`, error.message);
            throw new Error(`Secret retrieval failed: ${error.message}`);
        }
    }

    /**
     * Get multiple secrets at once
     * @param {string[]} secretNames - Array of secret names
     * @returns {Promise<Object>} Object with secret names as keys and values as values
     */
    async getSecrets(secretNames) {
        const secrets = {};
        
        await Promise.all(
            secretNames.map(async (secretName) => {
                try {
                    secrets[secretName] = await this.getSecret(secretName);
                } catch (error) {
                    console.error(`Failed to get secret ${secretName}:`, error.message);
                    secrets[secretName] = null;
                }
            })
        );

        return secrets;
    }

    /**
     * Clear the secret cache
     */
    clearCache() {
        this.cache.clear();
    }

    /**
     * Remove a specific secret from cache
     * @param {string} secretName - Name of the secret to remove from cache
     */
    removeFromCache(secretName) {
        this.cache.delete(secretName);
    }
}

module.exports = SecretManager;
