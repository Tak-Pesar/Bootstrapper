[Overview](../../README.md) / [Layers](../../layers.md) / Layer 219

# Layer 219

Compared with layer 218

* Date : 2025-12-05
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/4829c6d02810a3278ed97c65bb9973ba282410e0/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 218](../../layer/218/README.md)
* Next : [Layer 220](../../layer/220/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/219/](https://tl.liveproto.dev/layer/219/)

## Methods `+6 ~1`

### Added 6

```diff
+ account.deletePasskey#f5b5563f id:string = Bool;
+ account.getPasskeys#ea1f0c52 = account.Passkeys;
+ account.initPasskeyRegistration#429547e8 = account.PasskeyRegistrationOptions;
+ account.registerPasskey#55b41fd6 credential:InputPasskeyCredential = Passkey;
+ auth.finishPasskeyLogin#9857ad07 flags:# credential:InputPasskeyCredential from_dc_id:flags.0?int from_auth_key_id:flags.0?long = auth.Authorization;
+ auth.initPasskeyLogin#518ad0b7 api_id:int api_hash:string = auth.PasskeyLoginOptions;
```

[`account.deletePasskey`](../../method/account.deletePasskey/README.md) , [`account.getPasskeys`](../../method/account.getPasskeys/README.md) , [`account.initPasskeyRegistration`](../../method/account.initPasskeyRegistration/README.md) , [`account.registerPasskey`](../../method/account.registerPasskey/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.initPasskeyLogin`](../../method/auth.initPasskeyLogin/README.md)

### Changed 1

```diff
- messages.forwardMessages#41d41ade flags:# silent:flags.5?true background:flags.6?true with_my_score:flags.8?true drop_author:flags.11?true drop_media_captions:flags.12?true noforwards:flags.14?true allow_paid_floodskip:flags.19?true from_peer:InputPeer id:Vector<int> random_id:Vector<long> to_peer:InputPeer top_msg_id:flags.9?int reply_to:flags.22?InputReplyTo schedule_date:flags.10?int schedule_repeat_period:flags.24?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut video_timestamp:flags.20?int allow_paid_stars:flags.21?long suggested_post:flags.23?SuggestedPost = Updates;
+ messages.forwardMessages#13704a7c flags:# silent:flags.5?true background:flags.6?true with_my_score:flags.8?true drop_author:flags.11?true drop_media_captions:flags.12?true noforwards:flags.14?true allow_paid_floodskip:flags.19?true from_peer:InputPeer id:Vector<int> random_id:Vector<long> to_peer:InputPeer top_msg_id:flags.9?int reply_to:flags.22?InputReplyTo schedule_date:flags.10?int schedule_repeat_period:flags.24?int send_as:flags.13?InputPeer quick_reply_shortcut:flags.17?InputQuickReplyShortcut effect:flags.18?long video_timestamp:flags.20?int allow_paid_stars:flags.21?long suggested_post:flags.23?SuggestedPost = Updates;
```

[`messages.forwardMessages`](../../method/messages.forwardMessages/README.md)

## Constructors `+7 ~2`

### Added 7

```diff
+ account.passkeyRegistrationOptions#e16b5ce1 options:DataJSON = account.PasskeyRegistrationOptions;
+ account.passkeys#f8e0aa1c passkeys:Vector<Passkey> = account.Passkeys;
+ auth.passkeyLoginOptions#e2037789 options:DataJSON = auth.PasskeyLoginOptions;
+ inputPasskeyCredentialPublicKey#3c27b78f id:string raw_id:string response:InputPasskeyResponse = InputPasskeyCredential;
+ inputPasskeyResponseLogin#c31fc14a client_data:DataJSON authenticator_data:bytes signature:bytes user_handle:string = InputPasskeyResponse;
+ inputPasskeyResponseRegister#3e63935c client_data:DataJSON attestation_data:bytes = InputPasskeyResponse;
+ passkey#98613ebf flags:# id:string name:string date:int software_emoji_id:flags.0?long last_usage_date:flags.1?int = Passkey;
```

[`account.passkeyRegistrationOptions`](../../constructor/account.passkeyRegistrationOptions/README.md) , [`account.passkeys`](../../constructor/account.passkeys/README.md) , [`auth.passkeyLoginOptions`](../../constructor/auth.passkeyLoginOptions/README.md) , [`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md) , [`inputPasskeyResponseLogin`](../../constructor/inputPasskeyResponseLogin/README.md) , [`inputPasskeyResponseRegister`](../../constructor/inputPasskeyResponseRegister/README.md) , [`passkey`](../../constructor/passkey/README.md)

### Changed 2

```diff
- groupCallDonor#ee430c85 flags:# top:flags.0?true my:flags.1?true anonymous:flags.2?true peer_id:flags.3?Peer stars:long = GroupCallDonor;
+ groupCallDonor#ee430c85 flags:# top:flags.0?true my:flags.1?true peer_id:flags.3?Peer stars:long = GroupCallDonor;
- starsTransaction#13659eb0 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true stargift_upgrade:flags.18?true business_transfer:flags.21?true stargift_resale:flags.22?true posts_search:flags.24?true stargift_prepaid_upgrade:flags.25?true stargift_drop_original_details:flags.26?true phonegroup_message:flags.27?true stargift_auction_bid:flags.28?true id:string amount:StarsAmount date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int stargift:flags.14?StarGift floodskip_number:flags.15?int starref_commission_permille:flags.16?int starref_peer:flags.17?Peer starref_amount:flags.17?StarsAmount paid_messages:flags.19?int premium_gift_months:flags.20?int ads_proceeds_from_date:flags.23?int ads_proceeds_to_date:flags.23?int = StarsTransaction;
+ starsTransaction#13659eb0 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true stargift_upgrade:flags.18?true business_transfer:flags.21?true stargift_resale:flags.22?true posts_search:flags.24?true stargift_prepaid_upgrade:flags.25?true stargift_drop_original_details:flags.26?true phonegroup_message:flags.27?true stargift_auction_bid:flags.28?true offer:flags.29?true id:string amount:StarsAmount date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int stargift:flags.14?StarGift floodskip_number:flags.15?int starref_commission_permille:flags.16?int starref_peer:flags.17?Peer starref_amount:flags.17?StarsAmount paid_messages:flags.19?int premium_gift_months:flags.20?int ads_proceeds_from_date:flags.23?int ads_proceeds_to_date:flags.23?int = StarsTransaction;
```

[`groupCallDonor`](../../constructor/groupCallDonor/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md)

## Types `+6`

### Added 6

[`account.PasskeyRegistrationOptions`](../../type/account.PasskeyRegistrationOptions/README.md) , [`account.Passkeys`](../../type/account.Passkeys/README.md) , [`auth.PasskeyLoginOptions`](../../type/auth.PasskeyLoginOptions/README.md) , [`InputPasskeyCredential`](../../type/InputPasskeyCredential/README.md) , [`InputPasskeyResponse`](../../type/InputPasskeyResponse/README.md) , [`Passkey`](../../type/Passkey/README.md)
