[Overview](../../README.md) / [Layers](../../layers.md) / Layer 238

# Layer 238

Compared with layer 237

* Date : 2026-12-09
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/48b4c4b1aaa24244f6a1795a39c9d33c2e73b06b/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 237](../../layer/237/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/238/](https://tl.liveproto.dev/layer/238/)

The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer : telegramdesktop/tdesktop , tdlib/td

## Methods `-6`

### Removed 6

```diff
- account.confirmSimBind#6dbb3e3e flags:# phone_code_hash:string phone_code:string sim:flags.0?InputSimInfo = Updates;
- account.confirmSimBindOutbound#f5e5a683 token:string = Updates;
- account.getSimBindState#4e8a6aad = Updates;
- account.reportSimState#3e968b8 flags:# sim_present:flags.0?true sim_changed:flags.1?true sim:flags.2?InputSimInfo = Updates;
- account.requestSimBind#8fc93f87 settings:CodeSettings = auth.SentCode;
- account.requestSimBindOutbound#e4c9dede = account.SimBindChallenge;
```

## Constructors `~3 -2`

### Changed 3

```diff
- authorization#ad01d61d flags:# current:flags.0?true official_app:flags.1?true password_pending:flags.2?true encrypted_requests_disabled:flags.3?true call_requests_disabled:flags.4?true unconfirmed:flags.5?true sim_bind_primary:flags.6?true hash:long device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
+ authorization#ad01d61d flags:# current:flags.0?true official_app:flags.1?true password_pending:flags.2?true encrypted_requests_disabled:flags.3?true call_requests_disabled:flags.4?true unconfirmed:flags.5?true hash:long device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
- updateChannelTooLong#f4e4e5a flags:# channel_id:long pts:flags.0?int last_msg_id:flags.1?int last_msg_date:flags.1?int = Update;
+ updateChannelTooLong#97926e24 flags:# channel_id:long pts:flags.0?int last_msg_id:flags.1?int last_msg_date:flags.1?int last_message:flags.2?Message = Update;
- walletStakingInfo#77f36bf3 flags:# halted:flags.0?true deposits_closed:flags.1?true apr:double staked:long available:long pending_ton:long round_closes_at:int = wallet.StakingInfo;
+ walletStakingInfo#d90a0d4a flags:# halted:flags.0?true deposits_closed:flags.1?true apr:double staked:long available:long pending_ton:long round_closes_at:int daily_profit:flags.2?long monthly_profit:flags.3?long earned_total:flags.4?long = wallet.StakingInfo;
```

[`authorization`](../../constructor/authorization/README.md) , [`updateChannelTooLong`](../../constructor/updateChannelTooLong/README.md)

### Removed 2

```diff
- account.simBindChallenge#7a0a14f5 token:string expires:int numbers:Vector<string> = account.SimBindChallenge;
- null#56730bcc = Null;
```

[`null`](../../constructor/null/README.md)

## Types `-2`

### Removed 2

`account.SimBindChallenge`

[`Null`](../../type/Null/README.md)
