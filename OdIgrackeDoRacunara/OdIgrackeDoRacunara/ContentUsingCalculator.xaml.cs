using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;

namespace OdIgrackeDoRacunara
{
    /// <summary>
    /// Interaction logic for ContentUsingCalculator.xaml
    /// </summary>
    public partial class ContentUsingCalculator : Page
    {
        private List<Uri> playlist = new List<Uri>();
        private List<String> titles = new List<String>();
        private int currentMedia = 0;
        private bool isMediaPlaying = false;
        private BitmapImage imagePlayButton = new BitmapImage(new Uri("Slike/Play.png", UriKind.Relative));
        private BitmapImage imageStopButton = new BitmapImage(new Uri("Slike/Stop.png", UriKind.Relative));

        public ContentUsingCalculator()
        {
            InitializeComponent();

            playlist.Add(new Uri("Video/Video1.wmv", UriKind.Relative));
            titles.Add("1. Rad sa kalkulatorom");
            playlist.Add(new Uri("Video/Video2.wmv", UriKind.Relative));
            titles.Add("2. Dopunski dugmići kalkulatora");
            mediaPlayer.Source = playlist[currentMedia];
            lblTitle.Content = titles[currentMedia];
            buttonPrev.Visibility = System.Windows.Visibility.Hidden;
            btnPlayPause.Source = imagePlayButton;
            ColorPaths();
        }

        private void ButtonBack_Click(object sender, RoutedEventArgs e)
        {
            NavigationService nav = NavigationService.GetNavigationService(this);
            nav.Navigate(new Uri("ContentMenu.xaml", UriKind.Relative));
        }

        private void OnClikPlayMedia(object sender, RoutedEventArgs e)
        {
            isMediaPlaying = isMediaPlaying ? isMediaPlaying = false : isMediaPlaying = true;

            ColorPaths();
            if (isMediaPlaying)
            {
                mediaPlayer.Play();
                btnPlayPause.Source = imageStopButton;
            }
            else
            {
                mediaPlayer.Stop();
                btnPlayPause.Source = imagePlayButton;
            }
        }

        private void MediaOpened(object sender, RoutedEventArgs e)
        {

        }

        private void MediaEnded(object sender, RoutedEventArgs e)
        {
            GrabNextMedia();
        }

        private void buttonNext_Click(object sender, RoutedEventArgs e)
        {
            GrabNextMedia();
        }

        private void buttonPrev_Click(object sender, RoutedEventArgs e)
        {
            GrabPrevMedia();
        }

        private void GrabPrevMedia()
        {
            if (currentMedia > 0)
            {
                currentMedia--;
                mediaPlayer.Source = playlist[currentMedia];
                lblTitle.Content = titles[currentMedia];
                buttonNext.Visibility = System.Windows.Visibility.Visible;
            }
            ColorPaths();
            if (currentMedia == 0)
            {
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
            }
        }

        private void GrabNextMedia()
        {
            if (currentMedia < playlist.Count - 1)
            {
                currentMedia++;
                mediaPlayer.Source = playlist[currentMedia];
                lblTitle.Content = titles[currentMedia];
                buttonPrev.Visibility = System.Windows.Visibility.Visible;
            }
            else
            {
                mediaPlayer.Stop();
                btnPlayPause.Source = imagePlayButton;
                isMediaPlaying = false;
            }
            ColorPaths();
            if (currentMedia == playlist.Count - 1)
            {
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
            }
        }

        private void ImageButton_Click(object sender, RoutedEventArgs e)
        {
            HelpWindowUsingCalculator wnd = new HelpWindowUsingCalculator();
            wnd.ShowDialog();
        }

        private void Page_Unloaded(object sender, RoutedEventArgs e)
        {
            mediaPlayer.Stop();
        }

        private void MediaOne_Play(object sender, MouseButtonEventArgs e)
        {
            currentMedia = 0;
            mediaPlayer.Source = playlist[currentMedia];
            isMediaPlaying = true;
            lblTitle.Content = titles[currentMedia];
            btnPlayPause.Source = imageStopButton;
            SetNavButtonVisibility();
            ColorPaths();
            mediaPlayer.Play();
        }

        private void MediaTwo_Play(object sender, MouseButtonEventArgs e)
        {
            currentMedia = 1;
            mediaPlayer.Source = playlist[currentMedia];
            isMediaPlaying = true;
            lblTitle.Content = titles[currentMedia];
            btnPlayPause.Source = imageStopButton;
            SetNavButtonVisibility();
            ColorPaths();
            mediaPlayer.Play();
        }

        private void SetNavButtonVisibility()
        {
            if (currentMedia > 0 && currentMedia < playlist.Count - 1)
            {
                buttonPrev.Visibility = System.Windows.Visibility.Visible;
                buttonNext.Visibility = System.Windows.Visibility.Visible;
            }
            else if (currentMedia == 0)
            {
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
                buttonNext.Visibility = System.Windows.Visibility.Visible;
            }
            else
            {
                buttonPrev.Visibility = System.Windows.Visibility.Visible;
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
            }
        }

        private void CanvasMouseEnter(object sender, MouseEventArgs e)
        {
            Canvas canvas = sender as Canvas;
            (canvas.Children[0] as Shape).Fill = Brushes.LightSlateGray;
        }

        private void CanvasMouseLeave(object sender, MouseEventArgs e)
        {
            Canvas canvas = sender as Canvas;
            (canvas.Children[0] as Shape).Fill = Brushes.White;

            ColorPaths();
        }

        private void ColorPaths()
        {
            if (currentMedia == 0)
            {
                path1.Fill = Brushes.LightSlateGray;
                path.Fill = Brushes.White;
            }
            else
            {
                path.Fill = Brushes.LightSlateGray;
                path1.Fill = Brushes.White;
            }
        }
    }
}
