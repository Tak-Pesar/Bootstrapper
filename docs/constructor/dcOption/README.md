[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / dcOption

# dcOption

Data center

```tl
dcOption#18b7a10d flags:# ipv6:flags.0?true media_only:flags.1?true tcpo_only:flags.2?true cdn:flags.3?true static:flags.4?true this_port_only:flags.5?true id:int ip_address:string port:int secret:flags.10?bytes = DcOption;
```

* ID : `#18b7a10d`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/dcOption/](https://tl.liveproto.dev/constructor/dcOption/)
* Telegram docs : [core.telegram.org/constructor/dcOption](https://core.telegram.org/constructor/dcOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `ipv6` | `true` | Flag `flags.0` | Whether the specified IP is an IPv6 address |
| `media_only` | `true` | Flag `flags.1` | Whether this DC should only be used to download or upload files |
| `tcpo_only` | `true` | Flag `flags.2` | Whether this DC only supports connection with transport obfuscation |
| `cdn` | `true` | Flag `flags.3` | Whether this is a CDN DC |
| `static` | `true` | Flag `flags.4` | If set, this IP should be used when connecting through a proxy |
| `this_port_only` | `true` | Flag `flags.5` | If set, clients must connect using only the specified port, without trying any other port |
| `id` | `int` | Required | DC ID |
| `ip_address` | `string` | Required | IP address of DC |
| `port` | `int` | Required | Port |
| `secret` | `bytes` | Optional `flags.10` | If the tcpo\_only flag is set, specifies the secret to use when connecting using transport obfuscation |

## Type

[`DcOption`](../../type/DcOption/README.md)

## Related

[`updateDcOptions`](../../constructor/updateDcOptions/README.md) , [`nearestDc`](../../constructor/nearestDc/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md) , [`messageReportOption`](../../constructor/messageReportOption/README.md) , [`premiumSubscriptionOption`](../../constructor/premiumSubscriptionOption/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) , [`starsTopupOption`](../../constructor/starsTopupOption/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 78](../../layer/78/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 66](../../layer/66/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
