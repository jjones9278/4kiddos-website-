<?php

namespace App\Http\Controllers;

use App\Models\EventAttendee;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class QrCodeController extends Controller
{
    /**
     * Generate a QR code on-the-fly
     */
    public function generateQrCode(Request $request, $attendeeId)
    {
        $attendee = EventAttendee::findOrFail($attendeeId);
        
        if (empty($attendee->check_in_code)) {
            // Generate code if not exists
            $attendee->check_in_code = "attendee-{$attendee->id}-{$attendee->event_id}-" . md5($attendee->user_id . time());
            $attendee->save();
        }
        
        // Generate QR code using BaconQrCode with SVG backend
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString(route('attendee.check-in', ['code' => $attendee->check_in_code]));
        
        return Response::make($qrCodeSvg, 200, [
            'Content-Type' => 'image/svg+xml',
        ]);
    }
}