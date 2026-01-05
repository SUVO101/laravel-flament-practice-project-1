<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Notifications\PostStatusChanged;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\URL;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        //dd($data);;
        if($data['status']=='approved'){
            $data['approved_by'] = auth()->user()->name;
            $data['approved_at'] = now();
            //notification logic
            // 🔔 Send notification to author
            // $data['user_id']->notify(new PostStatusChanged($data['title'], 'approved', auth()->user()->name));
        }else if(in_array($data['status'],['pending','draft','rejected'])){
            $data['approved_by'] =null;
            $data['approved_at'] = null;
            //notification logic
            // 🔔 Send notification to author
            // if($data['status']=='rejected'){
            //     $data['user_id']->notify(new PostStatusChanged($data['title'], 'rejected', auth()->user()->name));
            // }
        }
        return $data;
       // dd($data);
    }

    protected function afterSave(): void
    {
        // this is the saved post
        $post = $this->record;
        //dd($post->user);
        
        // check status
        if(in_array($post->status,['approved','published','rejected'])){
            $post->user->notify(
                new PostStatusChanged(
                    $post->id,
                    $post->title,
                    $post->status,
                    auth()->user()->name
                )
            );
        }
        // if ($post->status === 'approved') {

        //     // notify author
        //     $post->user->notify(
        //         new PostStatusChanged(
        //             $post->id,
        //             $post->title,
        //             'approved',
        //             auth()->user()->name
        //         )
        //     );
        // }
        // if ($post->status === 'rejected') {

        //     // notify author
        //     $post->user->notify(
        //         new PostStatusChanged(
        //             $post->id,
        //             $post->title,
        //             'rejected',
        //             auth()->user()->name
        //         )
        //     );
        // }
    }
    // public function mount(string|int $record): void{
    //    dd(URL::current());
    // }
}
