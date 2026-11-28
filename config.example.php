<?php

function d($k, $v) {
	if (!defined($k)) define($k, $v);
}

d('ARI_CIPHERTEXT', '');
d('ARI_PARAM', '');

d('NOI_CIPHERTEXT', '');
d('ARI_PARAM', '');

d('POSTHOG_ENABLED', false);
d('POSTHOG_URL', '');
d('POSTHOG_SITE_ID', '');
